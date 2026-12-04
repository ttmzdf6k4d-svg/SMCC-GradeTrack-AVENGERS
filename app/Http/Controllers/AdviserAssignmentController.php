<?php

namespace App\Http\Controllers;

use App\Models\AdviserAssignment;
use App\Models\User;
use App\Models\Section;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdviserAssignmentController extends Controller
{
    /**
     * Display all adviser assignments.
     */
    public function index()
    {
        $assignments = AdviserAssignment::with([
            'adviser',
            'section',
            'academicYear',
        ])->latest()->get();

        return view('adviser-assignments.index', compact('assignments'));
    }

    /**
     * Show the adviser assignment form.
     */
    public function create()
    {
        $advisers = User::where('role', 'adviser')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $sections = Section::where('is_active', true)
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('adviser-assignments.create', compact(
            'advisers',
            'sections',
            'academicYears'
        ));
    }

    /**
     * Store a new adviser assignment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'adviser_id' => ['required', 'exists:users,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        $adviser = User::where('id', $validated['adviser_id'])
            ->where('role', 'adviser')
            ->where('is_active', true)
            ->first();

        if (!$adviser) {
            return back()
                ->withErrors([
                    'adviser_id' => 'Select an active Adviser account.',
                ])
                ->withInput();
        }

        $section = Section::where('id', $validated['section_id'])
            ->where('is_active', true)
            ->first();

        if (!$section) {
            return back()
                ->withErrors([
                    'section_id' => 'Select an active section.',
                ])
                ->withInput();
        }

        if ($section->academic_year_id != $validated['academic_year_id']) {
            return back()
                ->withErrors([
                    'section_id' => 'The selected section does not belong to the selected academic year.',
                ])
                ->withInput();
        }

        $alreadyAssigned = AdviserAssignment::where(
            'section_id',
            $validated['section_id']
        )
            ->where('academic_year_id', $validated['academic_year_id'])
            ->exists();

        if ($alreadyAssigned) {
            return back()
                ->withErrors([
                    'section_id' => 'This section already has an adviser assigned for the selected academic year.',
                ])
                ->withInput();
        }

        AdviserAssignment::create($validated);

        return redirect()
            ->route('adviser-assignments.index')
            ->with('success', 'Adviser assigned to the section successfully.');
    }

    /**
     * Remove an adviser assignment when no grade records depend on it.
     */
    public function destroy(AdviserAssignment $adviserAssignment)
    {
        $hasGradeSheets = DB::table('grade_sheets')
            ->where('section_id', $adviserAssignment->section_id)
            ->where('academic_year_id', $adviserAssignment->academic_year_id)
            ->exists();

        $hasSectionSubmissions = DB::table('section_submissions')
            ->where('section_id', $adviserAssignment->section_id)
            ->where('academic_year_id', $adviserAssignment->academic_year_id)
            ->exists();

        if ($hasGradeSheets || $hasSectionSubmissions) {
            return back()->with(
                'error',
                'This adviser assignment cannot be removed because grade sheets or section submissions are already associated with the section.'
            );
        }

        $adviserAssignment->delete();

        return redirect()
            ->route('adviser-assignments.index')
            ->with('success', 'Adviser assignment removed successfully.');
    }
}
