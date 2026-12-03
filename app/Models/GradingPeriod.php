<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradingPeriod extends Model
{
    protected $fillable = [
        'academic_year_id',
        'grade_level',
        'name',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'grade_level' => 'integer',
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }

    /**
     * Get the academic year this grading period belongs to.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Get the grade sheets associated with this grading period.
     */
    public function gradeSheets(): HasMany
    {
        return $this->hasMany(GradeSheet::class);
    }

    /**
     * Get the section submissions associated with this grading period.
     */
    public function sectionSubmissions(): HasMany
    {
        return $this->hasMany(SectionSubmission::class);
    }
}
