<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    /**
     * Official SMCC Senior High School strands.
     */
    private const STRANDS = [
        'STEM',
        'ABM',
        'HUMSS',
        'TVL - Maritime',
        'TVL - ICT',
        'TVL - HE',
    ];

    /**
     * Display all subjects.
     */
    public function index()
    {
        $subjects = Subject::with('academicYear')
            ->latest()
            ->get();

        return view('subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a subject.
     */
    public function create()
    {
        $schoolYears = AcademicYear::latest()->get();
        $strands = self::STRANDS;

        return view('subjects.create', compact('schoolYears', 'strands'));
    }

    /**
     * Store a newly created subject.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'grade_level' => ['required', 'in:11,12'],
            'strand' => ['required', Rule::in(self::STRANDS)],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        Subject::create([
            ...$validated,
            'is_active' => true,
        ]);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject added successfully.');
    }

    /**
     * Show the form for editing a subject.
     */
    public function edit(Subject $subject)
    {
        $schoolYears = AcademicYear::latest()->get();
        $strands = self::STRANDS;

        return view('subjects.edit', compact('subject', 'schoolYears', 'strands'));
    }

    /**
     * Update an existing subject.
     */
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'grade_level' => ['required', 'in:11,12'],
            'strand' => ['required', Rule::in(self::STRANDS)],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    /**
     * Toggle the active status of a subject.
     */
    public function toggleStatus(Subject $subject)
    {
        $subject->update([
            'is_active' => !$subject->is_active,
        ]);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject status updated successfully.');
    }
}
