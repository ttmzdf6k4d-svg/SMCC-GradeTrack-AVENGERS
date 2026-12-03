<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SectionController extends Controller
{
    private const STRANDS = [
        'STEM',
        'ABM',
        'HUMSS',
        'TVL - Maritime',
        'TVL - ICT',
        'TVL - HE',
    ];

    /**
     * Display all sections.
     */
    public function index()
    {
        $sections = Section::with('academicYear')
            ->orderBy('grade_level')
            ->orderBy('name')
            ->paginate(15);

        return view('sections.index', compact('sections'));
    }

    /**
     * Show the form for creating a section.
     */
    public function create()
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $strands = self::STRANDS;

        return view('sections.create', compact(
            'academicYears',
            'strands'
        ));
    }

    /**
     * Store a new section.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'grade_level' => ['required', 'in:11,12'],
            'strand' => ['required', Rule::in(self::STRANDS)],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'is_active' => ['required', 'boolean'],
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('sections', 'name')
                    ->where(fn ($query) => $query
                        ->where('grade_level', $request->grade_level)
                        ->where('strand', $request->strand)
                        ->where('academic_year_id', $request->academic_year_id)),
            ],
        ]);

        Section::create($validated);

        return redirect()->route('sections.index')
            ->with('success', 'Section created successfully.');
    }

    /**
     * Show the form for editing a section.
     */
    public function edit(Section $section)
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $strands = self::STRANDS;

        return view('sections.edit', compact(
            'section',
            'academicYears',
            'strands'
        ));
    }

    /**
     * Update an existing section.
     */
    public function update(Request $request, Section $section)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('sections', 'name')
                    ->ignore($section->id)
                    ->where(fn ($query) => $query
                        ->where('grade_level', $request->grade_level)
                        ->where('strand', $request->strand)
                        ->where('academic_year_id', $request->academic_year_id)),
            ],
            'grade_level' => ['required', 'in:11,12'],
            'strand' => ['required', Rule::in(self::STRANDS)],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        $section->update($validated);

        return redirect()->route('sections.index')
            ->with('success', 'Section updated successfully.');
    }

    /**
     * Activate or deactivate a section.
     */
    public function toggleStatus(Section $section)
    {
        $section->update([
            'is_active' => !$section->is_active,
        ]);

        return redirect()->route('sections.index')
            ->with('success', 'Section status updated successfully.');
    }
}
