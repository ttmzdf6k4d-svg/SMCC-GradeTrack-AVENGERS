
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add GradeTrack fields to Laravel's existing users table.
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['admin', 'adviser', 'subject_teacher'])
                ->default('subject_teacher');
            $t->boolean('is_active')->default(true);
        });

        Schema::create('academic_years', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->boolean('is_active')->default(false);
            $t->timestamps();
        });

        Schema::create('sections', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedTinyInteger('grade_level');
            $t->foreignId('academic_year_id')->constrained();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['name', 'grade_level', 'academic_year_id']);
        });

        Schema::create('subjects', function (Blueprint $t) {
            $t->id();
            $t->string('code');
            $t->string('name');
            $t->unsignedTinyInteger('grade_level');
            $t->foreignId('academic_year_id')->constrained();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['code', 'grade_level', 'academic_year_id']);
        });

        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->string('student_number')->unique();
            $t->string('first_name');
            $t->string('middle_name')->nullable();
            $t->string('last_name');
            $t->enum('enrollment_status', [
                'enrolled', 'inactive', 'transferred', 'graduated'
            ])->default('enrolled');
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('enrollments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained();
            $t->foreignId('section_id')->constrained();
            $t->foreignId('academic_year_id')->constrained();
            $t->timestamps();
            $t->unique(['student_id', 'academic_year_id']);
        });

        Schema::create('teacher_assignments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('teacher_id')->constrained('users');
            $t->foreignId('subject_id')->constrained();
            $t->foreignId('section_id')->constrained();
            $t->foreignId('academic_year_id')->constrained();
            $t->timestamps();
            $t->unique(
                ['teacher_id', 'subject_id', 'section_id', 'academic_year_id'],
                'teacher_assignment_unique'
            );
        });

        Schema::create('adviser_assignments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('adviser_id')->constrained('users');
            $t->foreignId('section_id')->constrained();
            $t->foreignId('academic_year_id')->constrained();
            $t->timestamps();
            $t->unique(
                ['adviser_id', 'section_id', 'academic_year_id'],
                'adviser_assignment_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adviser_assignments');
        Schema::dropIfExists('teacher_assignments');
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('students');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('academic_years');

        // Preserve Laravel's original users table.
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['role', 'is_active']);
        });
    }
};
