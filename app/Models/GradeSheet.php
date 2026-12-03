<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradeSheet extends Model
{
    protected $fillable = [
        'academic_year_id',
        'grading_period_id',
        'section_id',
        'subject_id',
        'teacher_id',
        'status',
        'submitted_at',
        'reviewed_at',
        'reviewer_id',
        'review_remarks',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    /**
     * Get the academic year of this grade sheet.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Get the grading period of this grade sheet.
     */
    public function gradingPeriod(): BelongsTo
    {
        return $this->belongsTo(GradingPeriod::class);
    }

    /**
     * Get the section of this grade sheet.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get the subject of this grade sheet.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Get the teacher responsible for this grade sheet.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get the administrator reviewing this grade sheet.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Get the grade entries belonging to this grade sheet.
     */
    public function entries(): HasMany
    {
        return $this->hasMany(GradeEntry::class);
    }

    /**
     * Get the submission history of this grade sheet.
     */
    public function history(): HasMany
    {
        return $this->hasMany(SubmissionHistory::class);
    }
}
