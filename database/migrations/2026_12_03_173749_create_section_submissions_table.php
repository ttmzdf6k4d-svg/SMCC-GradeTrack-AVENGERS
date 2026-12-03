
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the section submissions table.
     */
    public function up(): void
    {
        Schema::create('section_submissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->restrictOnDelete();

            $table->foreignId('grading_period_id')
                ->constrained('grading_periods')
                ->cascadeOnDelete();

            $table->foreignId('section_id')
                ->constrained('sections')
                ->restrictOnDelete();

            $table->foreignId('adviser_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('status', [
                'DRAFT',
                'SUBMITTED',
                'APPROVED',
                'RETURNED',
            ])->default('DRAFT');

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->foreignId('reviewer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('review_remarks')->nullable();

            $table->timestamps();

            $table->unique(
                ['grading_period_id', 'section_id'],
                'section_submission_period_unique'
            );

            $table->index('status');
        });
    }

    /**
     * Drop the section submissions table.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_submissions');
    }
};
