<?php

namespace App\Http\Controllers;

use App\Models\TeacherAssignment;
use App\Models\User;
use App\Models\Subject;
use App\Models\Section;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class TeacherAssignmentController extends Controller
{
    /**
     * Display all teacher assignments.
     */
    public function index()
    {
        $assignments = TeacherAssignment::with([
            'teacher',
            'subject',
            'section',
            'academicYear',
        ])->latest()->get();

        return view('teacher-assignments.index', compact('assignments'));
    }

    /**
     * Show the assignment creation form.
     */
    public function create()
    {
        $teachers = User::where('role', 'subject_teacher')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $subjects = Subject::where('is_active', true)
            ->orderBy('name')
            ->get();

        $sections = Section::where('is_active', true)
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get();

        $academicYears = AcademicYear::orderByDesc('start_date')->get();

        return view('teacher-assignments.create', compact(
            'teachers',
            'subjects',
            'sections',
            'academicYears'
        ));
    }

    /**
     * Save a new teacher assignment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => ['required', 'exists:users,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'section_id' => ['required', 'exists:sections,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        $teacher = User::where('id', $validated['teacher_id'])
            ->where('role', 'subject_teacher')
            ->where('is_active', true)
            ->first();

        if (!$teacher) {
            return back()
                ->withErrors(['teacher_id' => 'Select an active subject teacher.'])
                ->withInput();
        }

        $subject = Subject::where('id', $validated['subject_id'])
            ->where('is_active', true)
            ->first();

        $section = Section::where('id', $validated['section_id'])
            ->where('is_active', true)
            ->first();

        if (!$subject || !$section) {
            return back()
                ->withErrors(['subject_id' => 'Select an active subject and section.'])
                ->withInput();
        }

        if (
            $subject->academic_year_id != $validated['academic_year_id'] ||
            $section->academic_year_id != $validated['academic_year_id'] ||
            $subject->grade_level != $section->grade_level ||
            $subject->strand !== $section->strand
        ) {
            return back()
                ->withErrors([
                    'subject_id' => 'The subject and section must belong to the same academic year, grade level, and strand.',
                ])
                ->withInput();
        }

        $alreadyAssigned = TeacherAssignment::where('teacher_id', $validated['teacher_id'])
            ->where('subject_id', $validated['subject_id'])
            ->where('section_id', $validated['section_id'])
            ->where('academic_year_id', $validated['academic_year_id'])
            ->exists();

        if ($alreadyAssigned) {
            return back()
                ->withErrors(['teacher_id' => 'This teacher already has this assignment.'])
                ->withInput();
        }

        TeacherAssignment::create($validated);

        return redirect()->route('teacher-assignments.index')
            ->with('success', 'Teacher assignment created successfully.');
    }

    /**
     * Remove a teacher assignment.
     */
    public function destroy(TeacherAssignment $teacherAssignment)
    {
        if ($teacherAssignment->gradeSheets()->exists()) {
            return back()->with(
                'error',
                'This assignment cannot be removed because grade sheets are already associated with it.'
            );
        }

        $teacherAssignment->delete();

        return redirect()->route('teacher-assignments.index')
            ->with('success', 'Teacher assignment removed successfully.');
    }
}
