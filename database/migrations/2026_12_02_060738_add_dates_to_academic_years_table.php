<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
        });

        // Copy existing school year records into academic_years.
        $schoolYears = DB::table('school_years')->get();

        foreach ($schoolYears as $schoolYear) {
            DB::table('academic_years')->updateOrInsert(
                ['name' => $schoolYear->name],
                [
                    'is_active' => $schoolYear->is_active,
                    'start_date' => $schoolYear->start_date,
                    'end_date' => $schoolYear->end_date,
                    'created_at' => $schoolYear->created_at,
                    'updated_at' => $schoolYear->updated_at,
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::table('academic_years', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'end_date']);
        });
    }
};