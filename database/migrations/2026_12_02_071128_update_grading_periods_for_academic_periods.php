
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Update grading periods to support Grade 11 trimesters
     * and Grade 12 semesters.
     */
    public function up(): void
    {
        // Update the existing grading_periods table.
       // Add a separate index so the foreign key remains supported.
Schema::table('grading_periods', function (Blueprint $table) {
    $table->index(
        'academic_year_id',
        'grading_periods_academic_year_id_index'
    );
});

// Now safely remove the old quarter-based unique index.
Schema::table('grading_periods', function (Blueprint $table) {
    $table->dropUnique(
        'grading_periods_academic_year_id_quarter_unique'
    );

    $table->dropColumn('quarter');
});

        Schema::table('grading_periods', function (Blueprint $table) {
            $table->unsignedTinyInteger('grade_level')
                ->after('academic_year_id');

            $table->string('name')->after('grade_level');

            $table->unique(
                ['academic_year_id', 'grade_level', 'name'],
                'grading_periods_year_grade_name_unique'
            );
        });

        // Update grade_components.
        Schema::table('grade_components', function (Blueprint $table) {
            $table->dropColumn('quarter');
        });

        Schema::table('grade_components', function (Blueprint $table) {
            $table->foreignId('grading_period_id')
                ->after('academic_year_id')
                ->constrained('grading_periods')
                ->cascadeOnDelete();
        });

       // Update grade_sheets.
// Preserve foreign-key support for academic_year_id.
Schema::table('grade_sheets', function (Blueprint $table) {
    $table->index(
        'academic_year_id',
        'grade_sheets_academic_year_id_index'
    );
});

// Remove the old quarter-based indexes and column.
Schema::table('grade_sheets', function (Blueprint $table) {
    $table->dropUnique('grade_sheet_unique');
    $table->dropIndex('grade_sheets_status_quarter_index');
    $table->dropColumn('quarter');
});
        Schema::table('grade_sheets', function (Blueprint $table) {
            $table->foreignId('grading_period_id')
                ->after('academic_year_id')
                ->constrained('grading_periods');

            $table->unique(
                [
                    'grading_period_id',
                    'section_id',
                    'subject_id',
                    'teacher_id'
                ],
                'grade_sheet_period_unique'
            );

            $table->index(['status', 'grading_period_id']);
        });

        // Update deadlines.
        Schema::table('deadlines', function (Blueprint $table) {
            $table->dropColumn('quarter');
        });

        Schema::table('deadlines', function (Blueprint $table) {
            $table->foreignId('grading_period_id')
                ->after('academic_year_id')
                ->constrained('grading_periods')
                ->cascadeOnDelete();
        });
    }

    /**
     * Restore the previous quarter-based structure.
     * Rollback is blocked if grading period data exists,
     * because the old structure cannot represent both
     * academic calendars without losing information.
     */
    public function down(): void
    {
        foreach ([
            'grading_periods',
            'grade_components',
            'grade_sheets',
            'deadlines'
        ] as $table) {
            if (DB::table($table)->exists()) {
                throw new RuntimeException(
                    'Rollback blocked: grading data exists in ' . $table .
                    '. The previous quarter structure cannot safely represent it.'
                );
            }
        }

        // Restore deadlines.
        Schema::table('deadlines', function (Blueprint $table) {
            $table->dropConstrainedForeignId('grading_period_id');
            $table->unsignedTinyInteger('quarter');
        });

        // Restore grade_sheets.
        Schema::table('grade_sheets', function (Blueprint $table) {
            $table->dropUnique('grade_sheet_period_unique');
            $table->dropIndex(['status', 'grading_period_id']);
            $table->dropConstrainedForeignId('grading_period_id');
            $table->unsignedTinyInteger('quarter');
        });

        Schema::table('grade_sheets', function (Blueprint $table) {
            $table->unique(
                [
                    'academic_year_id',
                    'quarter',
                    'section_id',
                    'subject_id',
                    'teacher_id'
                ],
                'grade_sheet_unique'
            );

            $table->index(['status', 'quarter']);
        });

        // Restore grade_components.
        Schema::table('grade_components', function (Blueprint $table) {
            $table->dropConstrainedForeignId('grading_period_id');
            $table->unsignedTinyInteger('quarter');
        });

        // Restore grading_periods.
        Schema::table('grading_periods', function (Blueprint $table) {
            $table->dropUnique('grading_periods_year_grade_name_unique');
            $table->dropColumn(['grade_level', 'name']);
            $table->unsignedTinyInteger('quarter');
        });

        Schema::table('grading_periods', function (Blueprint $table) {
            $table->unique(['academic_year_id', 'quarter']);
        });
    }
};
