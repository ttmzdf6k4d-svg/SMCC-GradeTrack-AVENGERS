<?php

namespace App\Http\Controllers;

use App\Models\AdviserAssignment;
use App\Models\AuditLog;
use App\Models\GradeSheet;
use App\Models\GradingPeriod;
use App\Models\Section;
use App\Models\SectionSubmission;
use App\Models\TeacherAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SectionSubmissionController extends Controller
{
    /**
     * Display sections assigned to the adviser.
     */
    public function index()
    {
        abort_unless(auth()->user()->role === 'adviser', 403);

        $assignments = AdviserAssignment::with([
            'section',
            'academicYear',
        ])
            ->where('adviser_id', auth()->id())
            ->get();

        foreach ($assignments as $assignment) {
            $assignment->gradingPeriods = GradingPeriod::where(
                'academic_year_id',
                $assignment->academic_year_id
            )
                ->where('grade_level', $assignment->section->grade_level)
                ->orderBy('id')
                ->get();

            foreach ($assignment->gradingPeriods as $period) {
                $period->sectionSubmission = SectionSubmission::where(
                    'grading_period_id',
                    $period->id
                )
                    ->where('section_id', $assignment->section_id)
                    ->first();
            }
        }

        return view('adviser.sections.index', compact('assignments'));
    }

    /**
     * Display subject grade sheets for an assigned section and period.
     */
    public function show(Section $section, GradingPeriod $gradingPeriod)
    {
        abort_unless(auth()->user()->role === 'adviser', 403);

        $this->authorizeAdviser($section, $gradingPeriod);

        $assignments = TeacherAssignment::with([
            'teacher',
            'subject',
        ])
            ->where('section_id', $section->id)
            ->where('academic_year_id', $section->academic_year_id)
            ->get();

        foreach ($assignments as $assignment) {
            $assignment->gradeSheet = GradeSheet::with([
                'entries.student',
            ])
                ->where('grading_period_id', $gradingPeriod->id)
                ->where('section_id', $section->id)
                ->where('subject_id', $assignment->subject_id)
                ->where('teacher_id', $assignment->teacher_id)
                ->first();
        }

        $sectionSubmission = SectionSubmission::where(
            'grading_period_id',
            $gradingPeriod->id
        )
            ->where('section_id', $section->id)
            ->first();

        return view('adviser.sections.show', compact(
            'section',
            'gradingPeriod',
            'assignments',
            'sectionSubmission'
        ));
    }

    /**
     * Submit the complete section grade package to the administrator.
     *
     * Previously approved grade sheets remain approved. Only newly
     * submitted or resubmitted grade sheets are included for review.
     */
    public function submit(
        Request $request,
        Section $section,
        GradingPeriod $gradingPeriod
    ) {
        abort_unless($request->user()->role === 'adviser', 403);

        $this->authorizeAdviser($section, $gradingPeriod);

        $assignments = TeacherAssignment::where('section_id', $section->id)
            ->where('academic_year_id', $section->academic_year_id)
            ->get();

        if ($assignments->isEmpty()) {
            return back()->with(
                'error',
                'No subject teacher assignments exist for this section.'
            );
        }

        $studentIds = DB::table('enrollments')
            ->where('section_id', $section->id)
            ->where('academic_year_id', $section->academic_year_id)
            ->whereIn('student_id', function ($query) {
                $query->select('id')
                    ->from('students')
                    ->where('enrollment_status', 'enrolled')
                    ->whereNull('deleted_at');
            })
            ->pluck('student_id');

        if ($studentIds->isEmpty()) {
            return back()->with(
                'error',
                'There are no active students assigned to this section.'
            );
        }

        $hasNewSubmissions = false;

        foreach ($assignments as $assignment) {
            $sheet = GradeSheet::with('entries')
                ->where('grading_period_id', $gradingPeriod->id)
                ->where('section_id', $section->id)
                ->where('subject_id', $assignment->subject_id)
                ->where('teacher_id', $assignment->teacher_id)
                ->first();

            if (!$sheet) {
                return back()->with(
                    'error',
                    'A subject grade sheet has not yet been created. Every assigned subject must have a grade sheet.'
                );
            }

            /*
             * Previously approved sheets are already complete.
             * Do not require teachers to resubmit them.
             */
            if ($sheet->status === 'APPROVED') {
                continue;
            }

            /*
             * New or corrected sheets must be submitted by the teacher.
             */
            if ($sheet->status !== 'SUBMITTED') {
                return back()->with(
                    'error',
                    'Every new or returned subject grade sheet must be submitted by its teacher before the section can be submitted.'
                );
            }

            $hasNewSubmissions = true;

            foreach ($studentIds as $studentId) {
                $entry = $sheet->entries->firstWhere(
                    'student_id',
                    $studentId
                );

                if (
                    !$entry ||
                    $entry->final_grade === null ||
                    !is_numeric($entry->final_grade) ||
                    $entry->final_grade < 0 ||
                    $entry->final_grade > 100
                ) {
                    return back()->with(
                        'error',
                        'A subject grade sheet has missing or invalid student grades.'
                    );
                }
            }
        }

        /*
         * Prevent the Adviser from repeatedly submitting an already
         * approved section when no new subject grades are awaiting review.
         */
        if (!$hasNewSubmissions) {
            return back()->with(
                'error',
                'There are no new submitted subject grade sheets to forward to the Admin.'
            );
        }

        $existing = SectionSubmission::where(
            'grading_period_id',
            $gradingPeriod->id
        )
            ->where('section_id', $section->id)
            ->first();

        if ($existing && $existing->status === 'SUBMITTED') {
            return back()->with(
                'error',
                'This section submission is already awaiting Admin review.'
            );
        }

        DB::transaction(function () use (
            $request,
            $section,
            $gradingPeriod,
            $existing
        ) {
            $previousStatus = $existing?->status;

            $submission = SectionSubmission::updateOrCreate(
                [
                    'grading_period_id' => $gradingPeriod->id,
                    'section_id' => $section->id,
                ],
                [
                    'academic_year_id' => $section->academic_year_id,
                    'adviser_id' => $request->user()->id,
                    'status' => 'SUBMITTED',
                    'submitted_at' => now(),
                    'reviewed_at' => null,
                    'reviewer_id' => null,
                    'review_remarks' => null,
                ]
            );

            $remarks = $previousStatus === 'APPROVED'
                ? 'Additional subject grade sheets submitted for review. Previously approved grade sheets remain unchanged.'
                : 'Section grade package submitted to administrator.';

            $submission->histories()->create([
                'actor_id' => $request->user()->id,
                'previous_status' => $previousStatus,
                'new_status' => 'SUBMITTED',
                'remarks' => $remarks,
            ]);

            $this->recordAudit(
                $request,
                'SECTION SUBMISSION SUBMITTED',
                $submission,
                [
                    'section' => $section->name,
                    'grading_period' => $gradingPeriod->name,
                    'previous_status' => $previousStatus,
                    'new_status' => 'SUBMITTED',
                    'remarks' => $remarks,
                ]
            );
        });

        return redirect()
            ->route('adviser.sections.index')
            ->with('success', 'Section grades successfully submitted to the Admin.');
    }

    /**
     * Display all section submissions awaiting administrator review.
     */
    public function adminIndex()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $sectionSubmissions = SectionSubmission::with([
            'section',
            'gradingPeriod',
            'academicYear',
            'adviser',
        ])
            ->where('status', 'SUBMITTED')
            ->orderByDesc('submitted_at')
            ->paginate(15);

        return view(
            'admin.section-submissions.index',
            compact('sectionSubmissions')
        );
    }

    /**
     * Display all subject grade sheets for administrator review.
     */
    public function adminShow(SectionSubmission $sectionSubmission)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $sectionSubmission->load([
            'section',
            'gradingPeriod',
            'academicYear',
            'adviser',
            'reviewer',
            'histories.actor',
        ]);

        $gradeSheets = GradeSheet::with([
            'subject',
            'teacher',
            'entries.student',
        ])
            ->where('section_id', $sectionSubmission->section_id)
            ->where('grading_period_id', $sectionSubmission->grading_period_id)
            ->orderBy('subject_id')
            ->get();

        return view('admin.section-submissions.show', compact(
            'sectionSubmission',
            'gradeSheets'
        ));
    }

    /**
     * Approve or return a section submission.
     *
     * Only grade sheets currently submitted are affected.
     * Previously approved grade sheets remain approved and locked.
     */
    public function adminReview(
        Request $request,
        SectionSubmission $sectionSubmission
    ) {
        abort_unless($request->user()->role === 'admin', 403);

        if ($sectionSubmission->status !== 'SUBMITTED') {
            return redirect()
                ->route('admin.section-submissions.index')
                ->with('error', 'Only submitted section grades can be reviewed.');
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,return'],
            'remarks' => [
                $request->input('decision') === 'return' ? 'required' : 'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $newStatus = $validated['decision'] === 'approve'
            ? 'APPROVED'
            : 'RETURNED';

        DB::transaction(function () use (
            $request,
            $sectionSubmission,
            $validated,
            $newStatus
        ) {
            $previousStatus = $sectionSubmission->status;
            $remarks = $validated['remarks'] ?? null;

            $sectionSubmission->update([
                'status' => $newStatus,
                'reviewed_at' => now(),
                'reviewer_id' => $request->user()->id,
                'review_remarks' => $remarks,
            ]);

            /*
             * IMPORTANT:
             * Update only currently submitted grade sheets.
             * Never change previously approved grade sheets.
             */
            GradeSheet::where('section_id', $sectionSubmission->section_id)
                ->where('grading_period_id', $sectionSubmission->grading_period_id)
                ->where('status', 'SUBMITTED')
                ->update([
                    'status' => $newStatus,
                    'reviewed_at' => now(),
                    'reviewer_id' => $request->user()->id,
                    'review_remarks' => $remarks,
                ]);

            $sectionSubmission->histories()->create([
                'actor_id' => $request->user()->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'remarks' => $remarks,
            ]);

            $this->recordAudit(
                $request,
                $newStatus === 'APPROVED'
                    ? 'SECTION SUBMISSION APPROVED'
                    : 'SECTION SUBMISSION RETURNED',
                $sectionSubmission,
                [
                    'section' => $sectionSubmission->section->name,
                    'grading_period' => $sectionSubmission->gradingPeriod->name,
                    'previous_status' => $previousStatus,
                    'new_status' => $newStatus,
                    'remarks' => $remarks,
                ]
            );
        });

        $message = $newStatus === 'APPROVED'
            ? 'Section grades successfully approved.'
            : 'Section grades returned to the Adviser for correction.';

        return redirect()
            ->route('admin.section-submissions.index')
            ->with('success', $message);
    }

    /**
     * Record an action in the general audit log.
     */
    private function recordAudit(
        Request $request,
        string $action,
        SectionSubmission $submission,
        array $metadata = []
    ): void {
        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => SectionSubmission::class,
            'subject_id' => $submission->id,
            'metadata' => $metadata,
            'ip_address' => $request->ip(),
        ]);
    }

    /**
     * Verify adviser assignment and grading period.
     */
    private function authorizeAdviser(
        Section $section,
        GradingPeriod $gradingPeriod
    ): void {
        $assigned = AdviserAssignment::where('adviser_id', auth()->id())
            ->where('section_id', $section->id)
            ->where('academic_year_id', $section->academic_year_id)
            ->exists();

        abort_unless($assigned, 403);

        abort_unless(
            $gradingPeriod->academic_year_id == $section->academic_year_id &&
            $gradingPeriod->grade_level == $section->grade_level,
            404
        );
    }
}
