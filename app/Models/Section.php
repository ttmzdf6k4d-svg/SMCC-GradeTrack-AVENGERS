<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
   protected $fillable = [
    'name',
    'grade_level',
    'strand',
    'academic_year_id',
    'is_active',
];

    protected function casts(): array
    {
        return [
            'grade_level' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the academic year this section belongs to.
     */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /**
     * Get student assignments for this section.
     */
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get adviser assignments for this section.
     */
    public function adviserAssignments(): HasMany
    {
        return $this->hasMany(AdviserAssignment::class);
    }

    /**
     * Get teacher assignments for this section.
     */
    public function teacherAssignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    /**
     * Get section submissions for this section.
     */
    public function sectionSubmissions(): HasMany
    {
        return $this->hasMany(SectionSubmission::class);
    }
}
