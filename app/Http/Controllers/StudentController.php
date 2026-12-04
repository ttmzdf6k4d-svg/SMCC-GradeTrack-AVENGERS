<?php

namespace App\Http\Controllers;

use App\Models\AdviserAssignment;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Check whether the current user can manage student records.
     */
    private function authorizeStudentManagement(): void
    {
        abort_unless(
            in_array(auth()->user()->role, ['admin', 'adviser'], true),
            403
        );
    }

    /**
     * Get the sections an administrator or adviser can manage.
     */
    private function getAllowedAssignments()
    {
        if (auth()->user()->role === 'admin') {
            return Section::with('academicYear')
                ->orderBy('grade_level')
                ->orderBy('name')
                ->get();
        }

        return Section::with('academicYear')
            ->whereIn(
                'id',
                AdviserAssignment::where('adviser_id', auth()->id())
                    ->select('section_id')
            )
            ->whereIn(
                'academic_year_id',
                AdviserAssignment::where('adviser_id', auth()->id())
                    ->select('academic_year_id')
            )
            ->orderBy('grade_level')
            ->orderBy('name')
            ->get()
            ->filter(function ($section) {
                return AdviserAssignment::where('adviser_id', auth()->id())
                    ->where('section_id', $section->id)
                    ->where('academic_year_id', $section->academic_year_id)
                    ->exists();
            });
    }

    /**
     * Check whether a section and academic year are allowed.
     */
    private function canManageAssignment(int $sectionId, int $academicYearId): bool
    {
        if (auth()->user()->role === 'admin') {
            return Section::where('id', $sectionId)
                ->where('academic_year_id', $academicYearId)
                ->exists();
        }

        return AdviserAssignment::where('adviser_id', auth()->id())
            ->where('section_id', $sectionId)
            ->where('academic_year_id', $academicYearId)
            ->exists();
    }

    /**
     * Check whether the current user can manage a particular student.
     */
    private function authorizeStudent(Student $student): void
    {
        if (auth()->user()->role === 'admin') {
            return;
        }

        $assignments = AdviserAssignment::where(
            'adviser_id',
            auth()->id()
        )->get();

        abort_if($assignments->isEmpty(), 403);

        $hasAccess = $student->enrollments()
            ->where(function ($query) use ($assignments) {
                foreach ($assignments as $assignment) {
                    $query->orWhere(function ($subQuery) use ($assignment) {
                        $subQuery
                            ->where('section_id', $assignment->section_id)
                            ->where('academic_year_id', $assignment->academic_year_id);
                    });
                }
            })
            ->exists();

        abort_unless($hasAccess, 403);
    }

    /**
     * Record a student-related action in the audit log.
     */
    private function recordAudit(
        Request $request,
        string $action,
        Student $student,
        array $metadata = []
    ): void {
        AuditLog::create([
            'actor_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => Student::class,
            'subject_id' => $student->id,
            'metadata' => $metadata,
            'ip_address' => $request->ip(),
        ]);
    }

    /**
     * Display student records.
     */
    public function index(Request $request)
    {
        $this->authorizeStudentManagement();

        $students = Student::with([
            'enrollments.section',
            'enrollments.academicYear',
        ]);

        if (auth()->user()->role === 'adviser') {
            $assignments = AdviserAssignment::where(
                'adviser_id',
                auth()->id()
            )->get();

            if ($assignments->isEmpty()) {
                $students->whereRaw('1 = 0');
            } else {
                $students->whereHas('enrollments', function ($query) use ($assignments) {
                    $query->where(function ($subQuery) use ($assignments) {
                        foreach ($assignments as $assignment) {
                            $subQuery->orWhere(function ($nested) use ($assignment) {
                                $nested
                                    ->where('section_id', $assignment->section_id)
                                    ->where('academic_year_id', $assignment->academic_year_id);
                            });
                        }
                    });
                });
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $students->where(function ($query) use ($search) {
                $query->where('student_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        $students = $students
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a student.
     */
    public function create()
    {
        $this->authorizeStudentManagement();

        $assignments = $this->getAllowedAssignments();

        return view('students.create', compact('assignments'));
    }

    /**
     * Store a new student and their section assignment.
     */
    public function store(Request $request)
    {
        $this->authorizeStudentManagement();

        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:50',
                'unique:students,student_number',
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'enrollment_status' => [
                'required',
                Rule::in(['enrolled', 'inactive', 'transferred', 'graduated']),
            ],
            'section_id' => ['required', 'exists:sections,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        abort_unless(
            $this->canManageAssignment(
                (int) $validated['section_id'],
                (int) $validated['academic_year_id']
            ),
            403
        );

        DB::transaction(function () use ($validated, $request) {
            $student = Student::create([
                'student_number' => $validated['student_number'],
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'enrollment_status' => $validated['enrollment_status'],
            ]);

            Enrollment::create([
                'student_id' => $student->id,
                'section_id' => $validated['section_id'],
                'academic_year_id' => $validated['academic_year_id'],
            ]);

            $this->recordAudit(
                $request,
                'STUDENT CREATED',
                $student,
                [
                    'student_number' => $student->student_number,
                    'student_name' => trim(
                        $student->first_name . ' ' .
                        ($student->middle_name ? $student->middle_name . ' ' : '') .
                        $student->last_name
                    ),
                    'enrollment_status' => $student->enrollment_status,
                    'section_id' => (int) $validated['section_id'],
                    'academic_year_id' => (int) $validated['academic_year_id'],
                ]
            );
        });

        return redirect()
            ->route('students.index')
            ->with('success', 'Student record created successfully.');
    }

    /**
     * Show the form for editing a student.
     */
    public function edit(Student $student)
    {
        $this->authorizeStudentManagement();
        $this->authorizeStudent($student);

        $assignments = $this->getAllowedAssignments();

        $currentEnrollment = $student->enrollments()
            ->latest()
            ->first();

        return view('students.edit', compact(
            'student',
            'assignments',
            'currentEnrollment'
        ));
    }

    /**
     * Update student information and section assignment.
     */
    public function update(Request $request, Student $student)
    {
        $this->authorizeStudentManagement();
        $this->authorizeStudent($student);

        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('students', 'student_number')
                    ->ignore($student->id),
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'enrollment_status' => [
                'required',
                Rule::in(['enrolled', 'inactive', 'transferred', 'graduated']),
            ],
            'section_id' => ['required', 'exists:sections,id'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        abort_unless(
            $this->canManageAssignment(
                (int) $validated['section_id'],
                (int) $validated['academic_year_id']
            ),
            403
        );

        DB::transaction(function () use ($validated, $student, $request) {
            $previousEnrollment = $student->enrollments()
                ->where('academic_year_id', $validated['academic_year_id'])
                ->first();

            $previousData = [
                'student_number' => $student->student_number,
                'enrollment_status' => $student->enrollment_status,
                'section_id' => $previousEnrollment?->section_id,
            ];

            $student->update([
                'student_number' => $validated['student_number'],
                'first_name' => $validated['first_name'],
                'middle_name' => $validated['middle_name'] ?? null,
                'last_name' => $validated['last_name'],
                'enrollment_status' => $validated['enrollment_status'],
            ]);

            Enrollment::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'academic_year_id' => $validated['academic_year_id'],
                ],
                [
                    'section_id' => $validated['section_id'],
                ]
            );

            $this->recordAudit(
                $request,
                'STUDENT UPDATED',
                $student,
                [
                    'student_number' => $student->student_number,
                    'student_name' => trim(
                        $student->first_name . ' ' .
                        ($student->middle_name ? $student->middle_name . ' ' : '') .
                        $student->last_name
                    ),
                    'previous_data' => $previousData,
                    'new_data' => [
                        'student_number' => $student->student_number,
                        'enrollment_status' => $student->enrollment_status,
                        'section_id' => (int) $validated['section_id'],
                        'academic_year_id' => (int) $validated['academic_year_id'],
                    ],
                ]
            );
        });

        return redirect()
            ->route('students.index')
            ->with('success', 'Student record updated successfully.');
    }

    /**
     * Archive a student using soft deletion.
     */
    public function destroy(Request $request, Student $student)
    {
        $this->authorizeStudentManagement();
        $this->authorizeStudent($student);

        $studentData = [
            'student_number' => $student->student_number,
            'student_name' => trim(
                $student->first_name . ' ' .
                ($student->middle_name ? $student->middle_name . ' ' : '') .
                $student->last_name
            ),
            'enrollment_status' => $student->enrollment_status,
        ];

        DB::transaction(function () use ($student, $request, $studentData) {
            $this->recordAudit(
                $request,
                'STUDENT ARCHIVED',
                $student,
                $studentData
            );

            $student->delete();
        });

        return redirect()
            ->route('students.index')
            ->with('success', 'Student record archived successfully.');
    }
}
