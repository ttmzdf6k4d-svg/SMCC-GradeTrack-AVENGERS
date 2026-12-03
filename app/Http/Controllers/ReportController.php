<?php

namespace App\Http\Controllers;

use App\Models\AdviserAssignment;
use App\Models\GradeSheet;
use App\Models\SectionSubmission;
use App\Models\Student;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Ensure only administrators and advisers can access reports.
     */
    private function authorizeReportAccess(): void
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'adviser'], true),
            403
        );
    }

    /**
     * Ensure an adviser is assigned to the requested section and academic year.
     */
    private function authorizeAdviserAssignment(
        SectionSubmission $sectionSubmission
    ): void {
        if (auth()->user()->role === 'admin') {
            return;
        }

        $hasAssignment = AdviserAssignment::where(
            'adviser_id',
            auth()->id()
        )
            ->where('section_id', $sectionSubmission->section_id)
            ->where('academic_year_id', $sectionSubmission->academic_year_id)
            ->exists();

        abort_unless($hasAssignment, 403);
    }

    /**
     * Display approved section submissions available for reporting.
     */
    public function index()
    {
        $this->authorizeReportAccess();

        $submissions = SectionSubmission::with([
            'academicYear',
            'gradingPeriod',
            'section',
            'adviser',
            'reviewer',
        ])
            ->where('status', 'APPROVED');

        if (auth()->user()->role === 'adviser') {
            $assignments = AdviserAssignment::where(
                'adviser_id',
                auth()->id()
            )->get();

            $submissions->where(function ($query) use ($assignments) {
                foreach ($assignments as $assignment) {
                    $query->orWhere(function ($subQuery) use ($assignment) {
                        $subQuery
                            ->where('section_id', $assignment->section_id)
                            ->where('academic_year_id', $assignment->academic_year_id);
                    });
                }
            });
        }

        $submissions = $submissions
            ->latest('reviewed_at')
            ->paginate(15);

        return view('reports.index', compact('submissions'));
    }

    /**
     * Display the approved grade report for a section and grading period.
     */
    public function show(SectionSubmission $sectionSubmission)
    {
        $this->authorizeReportAccess();
        $this->authorizeAdviserAssignment($sectionSubmission);

        abort_unless(
            $sectionSubmission->status === 'APPROVED',
            403,
            'Reports are only available for approved section submissions.'
        );

        $sectionSubmission->load([
            'academicYear',
            'gradingPeriod',
            'section',
            'adviser',
            'reviewer',
        ]);

        $gradeSheets = GradeSheet::with([
            'subject',
            'teacher',
            'entries.student',
        ])
            ->where('academic_year_id', $sectionSubmission->academic_year_id)
            ->where('grading_period_id', $sectionSubmission->grading_period_id)
            ->where('section_id', $sectionSubmission->section_id)
            ->get()
            ->sortBy(function ($gradeSheet) {
                return $gradeSheet->subject?->code ?? '';
            })
            ->values();

        $subjects = $gradeSheets
            ->pluck('subject')
            ->filter()
            ->unique('id')
            ->sortBy('code')
            ->values();

        $students = Student::whereHas('enrollments', function ($query) use ($sectionSubmission) {
            $query
                ->where('section_id', $sectionSubmission->section_id)
                ->where('academic_year_id', $sectionSubmission->academic_year_id);
        })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->orderBy('student_number')
            ->get();

        $gradeMap = [];

        foreach ($gradeSheets as $gradeSheet) {
            foreach ($gradeSheet->entries as $entry) {
                if ($entry->student && $entry->final_grade !== null) {
                    $gradeMap[$entry->student_id][$gradeSheet->subject_id] =
                        (float) $entry->final_grade;
                }
            }
        }

        $reportRows = $students->map(function ($student) use ($subjects, $gradeMap) {
            $grades = [];

            foreach ($subjects as $subject) {
                $grades[$subject->id] =
                    $gradeMap[$student->id][$subject->id] ?? null;
            }

            $numericGrades = array_values(
                array_filter($grades, fn ($grade) => $grade !== null)
            );

            $average = count($numericGrades) > 0
                ? round(array_sum($numericGrades) / count($numericGrades), 2)
                : null;

            return (object) [
                'student' => $student,
                'grades' => $grades,
                'average' => $average,
            ];
        });

        return view('reports.show', compact(
            'sectionSubmission',
            'gradeSheets',
            'subjects',
            'reportRows'
        ));
    }
}
