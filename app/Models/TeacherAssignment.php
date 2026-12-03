<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeacherAssignment extends Model
{
    protected $fillable = [
        'teacher_id',
        'subject_id',
        'section_id',
        'academic_year_id',
    ];

    /**
     * Get the assigned teacher.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get the assigned subject.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the assigned section.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get the academic year.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Get grade sheets created from this assignment.
     */
    public function gradeSheets(): HasMany
    {
        return $this->hasMany(GradeSheet::class, 'teacher_id', 'teacher_id')
            ->where('subject_id', $this->subject_id)
            ->where('section_id', $this->section_id)
            ->where('academic_year_id', $this->academic_year_id);
    }
}
