<?php

namespace App\Http\Controllers;

use App\Models\GradeSheet;
use App\Models\SubmissionHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradeSheetController extends Controller
{
    private function ownedSheet(GradeSheet $sheet, int $userId): GradeSheet
    {
        abort_unless($sheet->teacher_id === $userId, 404);
        return $sheet;
    }

    public function index(Request $request)
    {
        $sheets = GradeSheet::where('teacher_id', $request->user()->id)->latest()->paginate(15);
        return view('grades.index', compact('sheets'));
    }

    public function show(Request $request, GradeSheet $gradeSheet)
    {
        $this->ownedSheet($gradeSheet, $request->user()->id);
        $gradeSheet->load('entries');
        return view('grades.show', compact('gradeSheet'));
    }

    public function saveDraft(Request $request, GradeSheet $gradeSheet)
    {
        $this->ownedSheet($gradeSheet, $request->user()->id);
        abort_unless(in_array($gradeSheet->status, ['DRAFT','RETURNED'], true), 403);

        // Grade-entry persistence is deliberately handled through validated, assignment-scoped
        // service logic in the next milestone; never mass-assign arbitrary student IDs here.
        $request->validate(['note' => ['nullable','string','max:1000']]);
        return back()->with('status', 'Draft endpoint is ready; grade-entry editor is the next implementation milestone.');
    }

    public function submit(Request $request, GradeSheet $gradeSheet)
    {
        $this->ownedSheet($gradeSheet, $request->user()->id);
        abort_unless(in_array($gradeSheet->status, ['DRAFT','RETURNED'], true), 403);

        if ($gradeSheet->entries()->count() === 0) {
            throw ValidationException::withMessages(['grades' => 'A grade sheet must contain grade entries before submission.']);
        }

        DB::transaction(function () use ($gradeSheet, $request) {
            $previous = $gradeSheet->status;
            $gradeSheet->update(['status' => 'SUBMITTED', 'submitted_at' => now(), 'review_remarks' => null]);
            SubmissionHistory::create([
                'grade_sheet_id' => $gradeSheet->id, 'actor_id' => $request->user()->id,
                'previous_status' => $previous, 'new_status' => 'SUBMITTED', 'remarks' => null
            ]);
        });

        return back()->with('status', 'Grade sheet submitted for review.');
    }
}
