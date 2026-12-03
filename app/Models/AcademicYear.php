<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    protected $table = 'academic_years';

    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get all grading periods under this academic year.
     */
    public function gradingPeriods(): HasMany
    {
        return $this->hasMany(GradingPeriod::class);
    }
    /**
 * Get all sections under this academic year.
 */
public function sections(): HasMany
{
    return $this->hasMany(Section::class);
}

    /**
     * Get all subject grade sheets under this academic year.
     */
    public function gradeSheets(): HasMany
    {
        return $this->hasMany(GradeSheet::class);
    }

    /**
     * Get all section submissions under this academic year.
     */
    public function sectionSubmissions(): HasMany
    {
        return $this->hasMany(SectionSubmission::class);
    }
}
