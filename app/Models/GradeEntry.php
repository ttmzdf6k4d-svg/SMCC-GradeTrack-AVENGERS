<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeEntry extends Model
{
    protected $fillable = ['grade_sheet_id','student_id','component_scores','computed_grade','final_grade','remarks'];
    protected function casts(): array { return ['component_scores'=>'array','computed_grade'=>'decimal:2','final_grade'=>'decimal:2']; }
}
