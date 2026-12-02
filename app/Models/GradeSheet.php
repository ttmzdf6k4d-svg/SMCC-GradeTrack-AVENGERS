<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GradeSheet extends Model
{
    protected $fillable = [
        'academic_year_id','quarter','section_id','subject_id','teacher_id','status',
        'submitted_at','reviewed_at','reviewer_id','review_remarks'
    ];
    protected function casts(): array
    {
        return ['submitted_at' => 'datetime', 'reviewed_at' => 'datetime'];
    }
    public function entries(): HasMany { return $this->hasMany(GradeEntry::class); }
    public function history(): HasMany { return $this->hasMany(SubmissionHistory::class); }
}
