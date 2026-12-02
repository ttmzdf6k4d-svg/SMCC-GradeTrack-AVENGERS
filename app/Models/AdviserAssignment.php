<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdviserAssignment extends Model
{
    protected $fillable = ['adviser_id','section_id','academic_year_id'];
}
