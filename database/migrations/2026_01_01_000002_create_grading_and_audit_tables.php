<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void {
  Schema::create('grading_periods', function(Blueprint $t){$t->id();$t->foreignId('academic_year_id')->constrained();$t->unsignedTinyInteger('quarter');$t->date('starts_at')->nullable();$t->date('ends_at')->nullable();$t->timestamps();$t->unique(['academic_year_id','quarter']);});
  Schema::create('grade_components', function(Blueprint $t){$t->id();$t->foreignId('academic_year_id')->constrained();$t->unsignedTinyInteger('quarter');$t->string('name');$t->decimal('weight',5,2);$t->boolean('is_active')->default(true);$t->timestamps();});
  Schema::create('grade_sheets', function(Blueprint $t){$t->id();$t->foreignId('academic_year_id')->constrained();$t->unsignedTinyInteger('quarter');$t->foreignId('section_id')->constrained();$t->foreignId('subject_id')->constrained();$t->foreignId('teacher_id')->constrained('users');$t->enum('status',['DRAFT','SUBMITTED','APPROVED','RETURNED'])->default('DRAFT');$t->timestamp('submitted_at')->nullable();$t->timestamp('reviewed_at')->nullable();$t->foreignId('reviewer_id')->nullable()->constrained('users');$t->text('review_remarks')->nullable();$t->timestamps();$t->unique(['academic_year_id','quarter','section_id','subject_id','teacher_id'],'grade_sheet_unique');$t->index(['status','quarter']);});
  Schema::create('grade_entries', function(Blueprint $t){$t->id();$t->foreignId('grade_sheet_id')->constrained()->cascadeOnDelete();$t->foreignId('student_id')->constrained();$t->json('component_scores')->nullable();$t->decimal('computed_grade',5,2)->nullable();$t->decimal('final_grade',5,2)->nullable();$t->string('remarks')->nullable();$t->timestamps();$t->unique(['grade_sheet_id','student_id']);});
  Schema::create('submission_histories', function(Blueprint $t){$t->id();$t->foreignId('grade_sheet_id')->constrained();$t->foreignId('actor_id')->constrained('users');$t->string('previous_status')->nullable();$t->string('new_status');$t->text('remarks')->nullable();$t->timestamps();});
  Schema::create('deadlines', function(Blueprint $t){$t->id();$t->foreignId('academic_year_id')->constrained();$t->unsignedTinyInteger('quarter');$t->foreignId('section_id')->nullable()->constrained();$t->foreignId('subject_id')->nullable()->constrained();$t->timestamp('due_at');$t->foreignId('created_by')->constrained('users');$t->timestamps();});
  Schema::create('notifications', function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained();$t->string('type');$t->json('data');$t->timestamp('read_at')->nullable();$t->timestamps();});
  Schema::create('audit_logs', function(Blueprint $t){$t->id();$t->foreignId('actor_id')->nullable()->constrained('users');$t->string('action');$t->string('subject_type')->nullable();$t->unsignedBigInteger('subject_id')->nullable();$t->json('metadata')->nullable();$t->string('ip_address',45)->nullable();$t->timestamps();$t->index(['subject_type','subject_id']);});
 }
 public function down(): void { foreach(['audit_logs','notifications','deadlines','submission_histories','grade_entries','grade_sheets','grade_components','grading_periods'] as $table) Schema::dropIfExists($table); }
};
