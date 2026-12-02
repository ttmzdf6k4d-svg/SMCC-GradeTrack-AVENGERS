<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionHistory extends Model
{
    protected $fillable = ['grade_sheet_id','actor_id','previous_status','new_status','remarks'];
}
