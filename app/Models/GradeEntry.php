<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradeEntry extends Model
{
    protected $fillable = [
        'grade_sheet_id',
        'student_id',
        'component_scores',
        'computed_grade',
        'final_grade',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'component_scores' => 'array',
            'computed_grade' => 'decimal:2',
            'final_grade' => 'decimal:2',
        ];
    }

    /**
     * Get the grade sheet this entry belongs to.
     */
    public function gradeSheet(): BelongsTo
    {
        return $this->belongsTo(GradeSheet::class);
    }

    /**
     * Get the student whose grade is recorded.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
