<?php

namespace App\Http\Controllers;

use App\Models\GradeSheet;
use App\Models\SubmissionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeReviewController extends Controller
{
    public function approve(Request $request, GradeSheet $gradeSheet)
    {
        abort_unless($gradeSheet->status === 'SUBMITTED', 409);
        DB::transaction(function () use ($gradeSheet, $request) {
            $old = $gradeSheet->status;
            $gradeSheet->update(['status'=>'APPROVED','reviewer_id'=>$request->user()->id,'reviewed_at'=>now()]);
            SubmissionHistory::create(['grade_sheet_id'=>$gradeSheet->id,'actor_id'=>$request->user()->id,'previous_status'=>$old,'new_status'=>'APPROVED']);
        });
        return back()->with('status', 'Grade sheet approved.');
    }

    public function return(Request $request, GradeSheet $gradeSheet)
    {
        $data = $request->validate(['remarks'=>['required','string','min:5','max:2000']]);
        abort_unless($gradeSheet->status === 'SUBMITTED', 409);
        DB::transaction(function () use ($gradeSheet, $request, $data) {
            $old = $gradeSheet->status;
            $gradeSheet->update(['status'=>'RETURNED','reviewer_id'=>$request->user()->id,'reviewed_at'=>now(),'review_remarks'=>$data['remarks']]);
            SubmissionHistory::create(['grade_sheet_id'=>$gradeSheet->id,'actor_id'=>$request->user()->id,'previous_status'=>$old,'new_status'=>'RETURNED','remarks'=>$data['remarks']]);
        });
        return back()->with('status', 'Grade sheet returned with remarks.');
    }
}
