<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Deadline;
use App\Models\GradingPeriod;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class DeadlineController extends Controller
{
    /**
     * Display all submission deadlines.
     */
    public function index()
    {
        $deadlines = Deadline::with([
            'academicYear',
            'gradingPeriod',
            'section',
            'subject',
            'creator',
        ])
            ->orderBy('due_at')
            ->paginate(15);

        return view('deadlines.index', compact('deadlines'));
    }

    /**
     * Display the deadline creation form.
     */
    public function create()
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        $gradingPeriods = GradingPeriod::with('academicYear')
            ->orderByDesc('academic_year_id')
            ->orderBy('grade_level')
            ->get();

        $sections = Section::with('academicYear')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        $subjects = Subject::with('academicYear')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        return view('deadlines.create', compact(
            'academicYears',
            'gradingPeriods',
            'sections',
            'subjects'
        ));
    }

    /**
     * Store a new submission deadline.
     */
    public function store(Request $request)
    {
        $validated = $this->validateDeadline($request);

        $this->checkDuplicateDeadline($validated);

        Deadline::create([
            'academic_year_id' => $validated['academic_year_id'],
            'grading_period_id' => $validated['grading_period_id'],
            'section_id' => $validated['section_id'] ?? null,
            'subject_id' => $validated['subject_id'] ?? null,
            'due_at' => $validated['due_at'],
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('deadlines.index')
            ->with('success', 'Submission deadline created successfully.');
    }

    /**
     * Display the deadline editing form.
     */
    public function edit(Deadline $deadline)
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        $gradingPeriods = GradingPeriod::with('academicYear')
            ->orderByDesc('academic_year_id')
            ->orderBy('grade_level')
            ->get();

        $sections = Section::with('academicYear')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        $subjects = Subject::with('academicYear')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        return view('deadlines.edit', compact(
            'deadline',
            'academicYears',
            'gradingPeriods',
            'sections',
            'subjects'
        ));
    }

    /**
     * Update an existing submission deadline.
     */
    public function update(Request $request, Deadline $deadline)
    {
        $validated = $this->validateDeadline($request);

        $this->checkDuplicateDeadline($validated, $deadline->id);

        $deadline->update([
            'academic_year_id' => $validated['academic_year_id'],
            'grading_period_id' => $validated['grading_period_id'],
            'section_id' => $validated['section_id'] ?? null,
            'subject_id' => $validated['subject_id'] ?? null,
            'due_at' => $validated['due_at'],
        ]);

        return redirect()
            ->route('deadlines.index')
            ->with('success', 'Submission deadline updated successfully.');
    }

    /**
     * Delete a submission deadline.
     */
    public function destroy(Deadline $deadline)
    {
        $deadline->delete();

        return redirect()
            ->route('deadlines.index')
            ->with('success', 'Submission deadline deleted successfully.');
    }

    /**
     * Validate deadline details and their academic relationships.
     */
    private function validateDeadline(Request $request): array
    {
        $validated = $request->validate([
            'academic_year_id' => [
                'required',
                'integer',
                'exists:academic_years,id',
            ],
            'grading_period_id' => [
                'required',
                'integer',
                'exists:grading_periods,id',
            ],
            'section_id' => [
                'nullable',
                'integer',
                'exists:sections,id',
            ],
            'subject_id' => [
                'nullable',
                'integer',
                'exists:subjects,id',
            ],
            'due_at' => [
                'required',
                'date',
            ],
        ]);

        $gradingPeriod = GradingPeriod::findOrFail(
            $validated['grading_period_id']
        );

        if (
            $gradingPeriod->academic_year_id !=
            $validated['academic_year_id']
        ) {
            throw ValidationException::withMessages([
                'grading_period_id' =>
                    'The selected grading period does not belong to the selected academic year.',
            ]);
        }

        if (!empty($validated['section_id'])) {
            $section = Section::findOrFail($validated['section_id']);

            if (
                $section->academic_year_id !=
                $validated['academic_year_id']
            ) {
                throw ValidationException::withMessages([
                    'section_id' =>
                        'The selected section does not belong to the selected academic year.',
                ]);
            }

            if ($section->grade_level != $gradingPeriod->grade_level) {
                throw ValidationException::withMessages([
                    'section_id' =>
                        'The selected section does not match the grading period grade level.',
                ]);
            }
        }

        if (!empty($validated['subject_id'])) {
            if (empty($validated['section_id'])) {
                throw ValidationException::withMessages([
                    'section_id' =>
                        'Select a section when setting a subject-specific deadline.',
                ]);
            }

            $subject = Subject::findOrFail($validated['subject_id']);

            if (
                $subject->academic_year_id !=
                $validated['academic_year_id']
            ) {
                throw ValidationException::withMessages([
                    'subject_id' =>
                        'The selected subject does not belong to the selected academic year.',
                ]);
            }

            if ($subject->grade_level != $gradingPeriod->grade_level) {
                throw ValidationException::withMessages([
                    'subject_id' =>
                        'The selected subject does not match the grading period grade level.',
                ]);
            }
        }

        return $validated;
    }

    /**
     * Prevent duplicate deadlines for the same academic scope.
     */
    private function checkDuplicateDeadline(
        array $validated,
        ?int $ignoreId = null
    ): void {
        $query = Deadline::where(
            'academic_year_id',
            $validated['academic_year_id']
        )
            ->where(
                'grading_period_id',
                $validated['grading_period_id']
            )
            ->where('section_id', $validated['section_id'] ?? null)
            ->where('subject_id', $validated['subject_id'] ?? null);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'due_at' =>
                    'A deadline already exists for this academic year, grading period, section, and subject.',
            ]);
        }
    }
}
