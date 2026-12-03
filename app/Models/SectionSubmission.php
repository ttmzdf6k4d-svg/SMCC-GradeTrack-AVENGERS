<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SectionSubmission extends Model
{
    protected $fillable = [
        'academic_year_id',
        'grading_period_id',
        'section_id',
        'adviser_id',
        'status',
        'submitted_at',
        'reviewed_at',
        'reviewer_id',
        'review_remarks',
    ];

    /**
     * Get the academic year for this submission.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Get the grading period for this submission.
     */
    public function gradingPeriod(): BelongsTo
    {
        return $this->belongsTo(GradingPeriod::class);
    }

    /**
     * Get the section covered by this submission.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    /**
     * Get the adviser who submitted the section grades.
     */
    public function adviser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'adviser_id');
    }

    /**
     * Get the administrator who reviewed the submission.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Get the history of this section submission.
     */
    public function histories(): HasMany
    {
        return $this->hasMany(SectionSubmissionHistory::class);
    }

    /**
     * Cast submission dates to datetime values.
     */
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }
}
