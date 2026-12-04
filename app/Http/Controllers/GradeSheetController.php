<?php

namespace App\Http\Controllers;

use App\Models\GradeSheet;
use App\Models\GradeEntry;
use App\Models\GradingPeriod;
use App\Models\TeacherAssignment;
use App\Models\AdviserAssignment;
use App\Models\Enrollment;
use App\Models\SubmissionHistory;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GradeSheetController extends Controller
{
    /**
     * Display grade sheets belonging to the logged-in teacher.
     */
    public function index(Request $request)
    {
        abort_unless(
            in_array($request->user()->role, ['subject_teacher', 'adviser']),
            403
        );

        $sheets = GradeSheet::with([
            'section',
            'subject',
            'gradingPeriod',
            'academicYear',
        ])
            ->where('teacher_id', $request->user()->id)
            ->latest()
            ->paginate(15);

        return view('grades.index', compact('sheets'));
    }

    /**
     * Show the teacher's available subject and section assignments.
     */
    public function create(Request $request)
    {
        abort_unless(
            in_array($request->user()->role, ['subject_teacher', 'adviser']),
            403
        );

        $assignments = TeacherAssignment::with([
            'subject',
            'section',
            'academicYear',
        ])
            ->where('teacher_id', $request->user()->id)
            ->whereHas('section', fn ($query) => $query->where('is_active', true))
            ->get()
            ->map(function ($assignment) {
                $assignment->availablePeriods = GradingPeriod::where(
                    'academic_year_id',
                    $assignment->academic_year_id
                )
                    ->where('grade_level', $assignment->section->grade_level)
                    ->orderBy('id')
                    ->get();

                return $assignment;
            });

        return view('grades.create', compact('assignments'));
    }

    /**
     * Create or open a grade sheet for an assigned subject and section.
     */
    public function store(Request $request)
    {
        abort_unless(
            in_array($request->user()->role, ['subject_teacher', 'adviser']),
            403
        );

        $validated = $request->validate([
            'teacher_assignment_id' => [
                'required',
                'integer',
                'exists:teacher_assignments,id',
            ],
            'grading_period_id' => [
                'required',
                'integer',
                'exists:grading_periods,id',
            ],
        ]);

        $assignment = TeacherAssignment::with(['section', 'subject'])
            ->where('id', $validated['teacher_assignment_id'])
            ->where('teacher_id', $request->user()->id)
            ->firstOrFail();

        $period = GradingPeriod::findOrFail(
            $validated['grading_period_id']
        );

        abort_unless(
            $period->academic_year_id == $assignment->academic_year_id
            && $period->grade_level == $assignment->section->grade_level,
            422,
            'The selected grading period does not match this section.'
        );

        $sheet = GradeSheet::firstOrCreate(
            [
                'grading_period_id' => $period->id,
                'section_id' => $assignment->section_id,
                'subject_id' => $assignment->subject_id,
                'teacher_id' => $request->user()->id,
            ],
            [
                'academic_year_id' => $assignment->academic_year_id,
                'status' => 'DRAFT',
            ]
        );

        if ($sheet->wasRecentlyCreated) {
            $this->recordAudit(
                $request,
                'GRADE SHEET CREATED',
                $sheet,
                [
                    'section' => $assignment->section->name,
                    'subject' => $assignment->subject->name,
                    'grading_period' => $period->name,
                ]
            );
        }

        return redirect()->route('grades.show', $sheet);
    }

    /**
     * Display a grade sheet.
     * Advisers may view sheets from their assigned sections.
     */
    public function show(Request $request, GradeSheet $gradeSheet)
    {
        $this->authorizeView($request, $gradeSheet);

        $gradeSheet->load([
            'section',
            'subject',
            'gradingPeriod',
            'academicYear',
            'teacher',
        ]);

        $students = Enrollment::with('student')
            ->where('section_id', $gradeSheet->section_id)
            ->where('academic_year_id', $gradeSheet->academic_year_id)
            ->whereHas('student', function ($query) {
                $query->where('enrollment_status', 'enrolled');
            })
            ->get()
            ->pluck('student')
            ->filter();

        $entries = $gradeSheet->entries()
            ->get()
            ->keyBy('student_id');

        $readOnly = $request->user()->role === 'adviser'
            && $gradeSheet->teacher_id != $request->user()->id;

        $hasEditableStudents = false;
        $hasAdditionalEntries = false;

        foreach ($students as $student) {
            $entry = $entries->get($student->id);

            if (in_array($gradeSheet->status, ['DRAFT', 'RETURNED'], true)) {
                $hasEditableStudents = true;
            }

            if (
                $gradeSheet->status === 'APPROVED'
                && !$readOnly
            ) {
                if (!$entry || $this->isAdditionalEntry($gradeSheet, $entry)) {
                    $hasEditableStudents = true;
                }

                if ($entry && $this->isAdditionalEntry($gradeSheet, $entry)) {
                    $hasAdditionalEntries = true;
                }
            }
        }

        return view('grades.show', compact(
            'gradeSheet',
            'students',
            'entries',
            'readOnly',
            'hasEditableStudents',
            'hasAdditionalEntries'
        ));
    }

    /**
     * Save grades as a draft.
     *
     * For approved sheets, only newly added students or previously
     * saved additional entries may be edited.
     */
    public function saveDraft(Request $request, GradeSheet $gradeSheet)
    {
        $this->authorizeTeacher($request, $gradeSheet);

        abort_unless(
            in_array($gradeSheet->status, ['DRAFT', 'RETURNED', 'APPROVED'], true),
            403,
            'This grade sheet cannot be edited in its current status.'
        );

        $studentIds = Enrollment::where('section_id', $gradeSheet->section_id)
            ->where('academic_year_id', $gradeSheet->academic_year_id)
            ->whereHas('student', function ($query) {
                $query->where('enrollment_status', 'enrolled');
            })
            ->pluck('student_id');

        $validated = $request->validate([
            'grades' => ['required', 'array'],
            'grades.*' => ['nullable', 'numeric', 'between:0,100'],
        ]);

        DB::transaction(function () use (
            $validated,
            $studentIds,
            $gradeSheet
        ) {
            foreach ($validated['grades'] as $studentId => $finalGrade) {
                $studentId = (int) $studentId;

                if (!$studentIds->contains($studentId)) {
                    throw ValidationException::withMessages([
                        'grades' => 'A submitted student does not belong to this section.',
                    ]);
                }

                $existingEntry = GradeEntry::where(
                    'grade_sheet_id',
                    $gradeSheet->id
                )
                    ->where('student_id', $studentId)
                    ->first();

                /*
                 * An approved grade sheet must never overwrite
                 * an existing previously approved student grade.
                 */
                if (
                    $gradeSheet->status === 'APPROVED'
                    && $existingEntry
                    && !$this->isAdditionalEntry($gradeSheet, $existingEntry)
                ) {
                    throw ValidationException::withMessages([
                        'grades' => 'Previously approved student grades cannot be changed.',
                    ]);
                }

                GradeEntry::updateOrCreate(
                    [
                        'grade_sheet_id' => $gradeSheet->id,
                        'student_id' => $studentId,
                    ],
                    [
                        'component_scores' => null,
                        'computed_grade' => null,
                        'final_grade' => $finalGrade === null || $finalGrade === ''
                            ? null
                            : $finalGrade,
                    ]
                );
            }

            if ($gradeSheet->status === 'RETURNED') {
                $gradeSheet->update([
                    'status' => 'DRAFT',
                    'review_remarks' => null,
                    'submitted_at' => null,
                ]);
            }
        });

        $action = $gradeSheet->status === 'APPROVED'
            ? 'ADDITIONAL STUDENT GRADES SAVED'
            : 'GRADE SHEET DRAFT SAVED';

        $this->recordAudit(
            $request,
            $action,
            $gradeSheet,
            [
                'section_id' => $gradeSheet->section_id,
                'subject_id' => $gradeSheet->subject_id,
                'grading_period_id' => $gradeSheet->grading_period_id,
                'students_updated' => count($validated['grades']),
                'sheet_status' => $gradeSheet->status,
            ]
        );

        return back()->with(
            'success',
            $gradeSheet->status === 'APPROVED'
                ? 'Additional student grades saved. Previously approved grades remain unchanged.'
                : 'Final grades saved as draft.'
        );
    }

    /**
     * Validate and submit the teacher's grade sheet to the Adviser.
     */
    public function submit(Request $request, GradeSheet $gradeSheet)
    {
        $this->authorizeTeacher($request, $gradeSheet);

        abort_unless(
            in_array($gradeSheet->status, ['DRAFT', 'RETURNED', 'APPROVED'], true),
            403,
            'This grade sheet cannot be submitted in its current status.'
        );

        $studentIds = Enrollment::where('section_id', $gradeSheet->section_id)
            ->where('academic_year_id', $gradeSheet->academic_year_id)
            ->whereHas('student', function ($query) {
                $query->where('enrollment_status', 'enrolled');
            })
            ->pluck('student_id');

        if ($studentIds->isEmpty()) {
            throw ValidationException::withMessages([
                'grades' => 'There are no enrolled students in this section.',
            ]);
        }

        $entries = $gradeSheet->entries()
            ->whereIn('student_id', $studentIds)
            ->get()
            ->keyBy('student_id');

        foreach ($studentIds as $studentId) {
            $entry = $entries->get($studentId);

            if (!$entry) {
                throw ValidationException::withMessages([
                    'grades' => 'Every enrolled student must have a saved final grade.',
                ]);
            }

            if (
                $entry->final_grade === null
                || !is_numeric($entry->final_grade)
                || $entry->final_grade < 0
                || $entry->final_grade > 100
            ) {
                throw ValidationException::withMessages([
                    'grades' => 'Enter a valid final grade between 0 and 100 for every student.',
                ]);
            }
        }

        /*
         * An approved sheet can only be resubmitted when it contains
         * at least one additional student grade entered after approval.
         */
        if ($gradeSheet->status === 'APPROVED') {
            $hasAdditionalEntries = $entries->contains(
                fn ($entry) => $this->isAdditionalEntry($gradeSheet, $entry)
            );

            if (!$hasAdditionalEntries) {
                throw ValidationException::withMessages([
                    'grades' => 'There are no additional student grades to submit.',
                ]);
            }
        }

        DB::transaction(function () use ($gradeSheet, $request) {
            $previous = $gradeSheet->status;

            $gradeSheet->update([
                'status' => 'SUBMITTED',
                'submitted_at' => now(),
                'review_remarks' => null,
            ]);

            SubmissionHistory::create([
                'grade_sheet_id' => $gradeSheet->id,
                'actor_id' => $request->user()->id,
                'previous_status' => $previous,
                'new_status' => 'SUBMITTED',
                'remarks' => $previous === 'APPROVED'
                    ? 'Additional grades for newly added students submitted. Previously approved grades remain unchanged.'
                    : null,
            ]);

            $this->recordAudit(
                $request,
                $previous === 'APPROVED'
                    ? 'ADDITIONAL STUDENT GRADES SUBMITTED'
                    : 'GRADE SHEET SUBMITTED',
                $gradeSheet,
                [
                    'previous_status' => $previous,
                    'new_status' => 'SUBMITTED',
                    'section_id' => $gradeSheet->section_id,
                    'subject_id' => $gradeSheet->subject_id,
                    'grading_period_id' => $gradeSheet->grading_period_id,
                ]
            );
        });

        return redirect()->route('grades.index')
            ->with(
                'success',
                'Grade sheet submitted to the Adviser for review.'
            );
    }

    /**
     * Determine whether an entry was added after the sheet was approved.
     */
    private function isAdditionalEntry(
        GradeSheet $gradeSheet,
        GradeEntry $entry
    ): bool {
        if (!$gradeSheet->reviewed_at || !$entry->created_at) {
            return false;
        }

        return $entry->created_at->greaterThanOrEqualTo(
            $gradeSheet->reviewed_at
        );
    }

    /**
     * Record an action in the general audit log.
     */
    private function recordAudit(
        Request $request,
        string $action,
        GradeSheet $gradeSheet,
        array $metadata = []
    ): void {
        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => GradeSheet::class,
            'subject_id' => $gradeSheet->id,
            'metadata' => $metadata,
            'ip_address' => $request->ip(),
        ]);
    }

    /**
     * Authorize viewing for the teacher or assigned Adviser.
     */
    private function authorizeView(
        Request $request,
        GradeSheet $gradeSheet
    ): void {
        $user = $request->user();

        if ($user->role === 'subject_teacher' || $user->role === 'adviser') {
            if ($gradeSheet->teacher_id == $user->id) {
                $assignmentExists = TeacherAssignment::where(
                    'teacher_id',
                    $user->id
                )
                    ->where('subject_id', $gradeSheet->subject_id)
                    ->where('section_id', $gradeSheet->section_id)
                    ->where('academic_year_id', $gradeSheet->academic_year_id)
                    ->exists();

                abort_unless($assignmentExists, 403);

                return;
            }

            if ($user->role === 'adviser') {
                $adviserAssignmentExists = AdviserAssignment::where(
                    'adviser_id',
                    $user->id
                )
                    ->where('section_id', $gradeSheet->section_id)
                    ->where('academic_year_id', $gradeSheet->academic_year_id)
                    ->exists();

                abort_unless($adviserAssignmentExists, 403);

                return;
            }
        }

        abort(403, 'You are not authorized to access this grade sheet.');
    }

    /**
     * Ensure the logged-in teacher owns the grade sheet.
     */
    private function authorizeTeacher(
        Request $request,
        GradeSheet $gradeSheet
    ): void {
        abort_unless(
            in_array($request->user()->role, ['subject_teacher', 'adviser']),
            403
        );

        abort_unless(
            $gradeSheet->teacher_id == $request->user()->id,
            404
        );

        $assignmentExists = TeacherAssignment::where(
            'teacher_id',
            $request->user()->id
        )
            ->where('subject_id', $gradeSheet->subject_id)
            ->where('section_id', $gradeSheet->section_id)
            ->where('academic_year_id', $gradeSheet->academic_year_id)
            ->exists();

        abort_unless($assignmentExists, 403);
    }
}
