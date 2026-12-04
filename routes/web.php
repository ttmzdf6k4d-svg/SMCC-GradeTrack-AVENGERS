
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GradeSheetController;
use App\Http\Controllers\TeacherAssignmentController;
use App\Http\Controllers\AdviserAssignmentController;
use App\Http\Controllers\GradeComponentController;
use App\Http\Controllers\SectionSubmissionController;
use App\Http\Controllers\AuditTrailController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DeadlineController;
use App\Http\Controllers\NotificationController;

use App\Models\AcademicYear;
use App\Models\GradingPeriod;
use App\Models\User;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Notifications
    Route::prefix('notifications')
        ->name('notifications.')
        ->group(function () {

            Route::get('/', [NotificationController::class, 'index'])
                ->name('index');

            Route::patch('/{notification}/read', [NotificationController::class, 'markAsRead'])
                ->name('read');

            Route::patch('/read-all', [NotificationController::class, 'markAllAsRead'])
                ->name('read-all');
        });

    // Submission History and Audit Trail
    Route::get('/audit-trail', [AuditTrailController::class, 'index'])
        ->middleware('role:admin,adviser,subject_teacher')
        ->name('audit-trail.index');

    // REPORT GENERATION - ADMIN AND ADVISERS
    Route::middleware('role:admin,adviser')
        ->prefix('reports')
        ->name('reports.')
        ->group(function () {

            Route::get('/', [ReportController::class, 'index'])
                ->name('index');

            Route::get('/{sectionSubmission}', [ReportController::class, 'show'])
                ->name('show');
        });

    // ADMIN ONLY ROUTES
    Route::middleware('role:admin')->group(function () {

        // Academic Year Management

        Route::get('/school-years', function () {
            $schoolYears = AcademicYear::latest()->get();

            return view('school-years.index', compact('schoolYears'));
        })->name('school-years.index');

        Route::get('/school-years/create', function () {
            return view('school-years.create');
        })->name('school-years.create');

        Route::post('/school-years', function (Request $request) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255', 'unique:academic_years,name'],
                'start_date' => ['required', 'date'],
                'end_date' => ['required', 'date', 'after:start_date'],
            ]);

            AcademicYear::create([
                ...$validated,
                'is_active' => false,
            ]);

            return redirect()->route('school-years.index')
                ->with('success', 'Academic year created successfully.');
        })->name('school-years.store');

        // Grading Period Management

        Route::get('/grading-periods', function () {
            $gradingPeriods = GradingPeriod::with('academicYear')
                ->orderBy('grade_level')
                ->get();

            $schoolYears = AcademicYear::latest()->get();

            return view('grading-periods.index', compact(
                'gradingPeriods',
                'schoolYears'
            ));
        })->name('grading-periods.index');

        Route::get('/grading-periods/create', function () {
            $schoolYears = AcademicYear::latest()->get();

            return view('grading-periods.create', compact('schoolYears'));
        })->name('grading-periods.create');

        Route::get('/grading-periods/{gradingPeriod}/edit', function (GradingPeriod $gradingPeriod) {
            $schoolYears = AcademicYear::latest()->get();

            return view('grading-periods.edit', compact(
                'gradingPeriod',
                'schoolYears'
            ));
        })->name('grading-periods.edit');

        Route::post('/grading-periods', function (Request $request) {
            $validated = $request->validate([
                'academic_year_id' => ['required', 'exists:academic_years,id'],
                'grade_level' => ['required', 'in:11,12'],
                'name' => ['required', 'string'],
                'starts_at' => ['nullable', 'date'],
                'ends_at' => [
                    'nullable',
                    'date',
                    function ($attribute, $value, $fail) use ($request) {
                        if (
                            $value &&
                            $request->filled('starts_at') &&
                            $value < $request->input('starts_at')
                        ) {
                            $fail('The end date must be on or after the start date.');
                        }
                    },
                ],
            ]);

            $allowedPeriods = $validated['grade_level'] == 11
                ? ['1st Trimester', '2nd Trimester', '3rd Trimester']
                : ['1st Semester', '2nd Semester'];

            if (!in_array($validated['name'], $allowedPeriods, true)) {
                return back()
                    ->withErrors([
                        'name' => 'That grading period does not belong to the selected grade level.'
                    ])
                    ->withInput();
            }

            $exists = GradingPeriod::where('academic_year_id', $validated['academic_year_id'])
                ->where('grade_level', $validated['grade_level'])
                ->where('name', $validated['name'])
                ->exists();

            if ($exists) {
                return back()
                    ->withErrors([
                        'name' => 'This grading period already exists for that academic year and grade level.'
                    ])
                    ->withInput();
            }

            GradingPeriod::create($validated);

            return redirect()->route('grading-periods.index')
                ->with('success', 'Grading period created successfully.');
        })->name('grading-periods.store');

        Route::put('/grading-periods/{gradingPeriod}', function (Request $request, GradingPeriod $gradingPeriod) {
            $validated = $request->validate([
                'academic_year_id' => ['required', 'exists:academic_years,id'],
                'grade_level' => ['required', 'in:11,12'],
                'name' => ['required', 'string'],
                'starts_at' => ['nullable', 'date'],
                'ends_at' => [
                    'nullable',
                    'date',
                    function ($attribute, $value, $fail) use ($request) {
                        if (
                            $value &&
                            $request->filled('starts_at') &&
                            $value < $request->input('starts_at')
                        ) {
                            $fail('The end date must be on or after the start date.');
                        }
                    },
                ],
            ]);

            $allowedPeriods = $validated['grade_level'] == 11
                ? ['1st Trimester', '2nd Trimester', '3rd Trimester']
                : ['1st Semester', '2nd Semester'];

            if (!in_array($validated['name'], $allowedPeriods, true)) {
                return back()
                    ->withErrors([
                        'name' => 'That grading period does not belong to the selected grade level.'
                    ])
                    ->withInput();
            }

            $duplicate = GradingPeriod::where('academic_year_id', $validated['academic_year_id'])
                ->where('grade_level', $validated['grade_level'])
                ->where('name', $validated['name'])
                ->where('id', '!=', $gradingPeriod->id)
                ->exists();

            if ($duplicate) {
                return back()
                    ->withErrors([
                        'name' => 'This grading period already exists for that academic year and grade level.'
                    ])
                    ->withInput();
            }

            $gradingPeriod->update($validated);

            return redirect()->route('grading-periods.index')
                ->with('success', 'Grading period updated successfully.');
        })->name('grading-periods.update');

        Route::delete('/grading-periods/{gradingPeriod}', function (GradingPeriod $gradingPeriod) {
            if ($gradingPeriod->gradeSheets()->exists()) {
                return redirect()->route('grading-periods.index')
                    ->with('error', 'This grading period cannot be deleted because grade sheets are already associated with it.');
            }

            $gradingPeriod->delete();

            return redirect()->route('grading-periods.index')
                ->with('success', 'Grading period deleted successfully.');
        })->name('grading-periods.destroy');

        // Grade Component Management

        Route::get('/grading-periods/{gradingPeriod}/components', [GradeComponentController::class, 'index'])
            ->name('grade-components.index');

        Route::post('/grading-periods/{gradingPeriod}/components', [GradeComponentController::class, 'store'])
            ->name('grade-components.store');

        Route::put('/grading-periods/{gradingPeriod}/components/{gradeComponent}', [GradeComponentController::class, 'update'])
            ->name('grade-components.update');

        Route::delete('/grading-periods/{gradingPeriod}/components/{gradeComponent}', [GradeComponentController::class, 'destroy'])
            ->name('grade-components.destroy');

        // User Management

        Route::get('/users', function () {
            $users = User::latest()->get();

            return view('users.index', compact('users'));
        })->name('users.index');

        Route::get('/users/create', function () {
            return view('users.create');
        })->name('users.create');

        Route::post('/users', function (Request $request) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'role' => ['required', 'in:admin,adviser,subject_teacher'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);

            return redirect()->route('users.index')
                ->with('success', 'User account created successfully.');
        })->name('users.store');

        Route::get('/users/{user}/edit', function (User $user) {
            return view('users.edit', ['person' => $user]);
        })->name('users.edit');

        Route::put('/users/{user}', function (Request $request, User $user) {
            $validated = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
                'role' => ['required', 'in:admin,adviser,subject_teacher'],
            ]);

            $user->update($validated);

            return redirect()->route('users.index')
                ->with('success', 'User account updated successfully.');
        })->name('users.update');

        Route::patch('/users/{user}/status', function (User $user) {
            if ($user->id === auth()->id()) {
                return redirect()->route('users.index')
                    ->with('error', 'You cannot deactivate your own account.');
            }

            $user->update([
                'is_active' => !$user->is_active,
            ]);

            return redirect()->route('users.index')
                ->with('success', 'User status updated successfully.');
        })->name('users.status');

        // Subject Management

        Route::get('/subjects', [SubjectController::class, 'index'])
            ->name('subjects.index');

        Route::get('/subjects/create', [SubjectController::class, 'create'])
            ->name('subjects.create');

        Route::post('/subjects', [SubjectController::class, 'store'])
            ->name('subjects.store');

        Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])
            ->name('subjects.edit');

        Route::put('/subjects/{subject}', [SubjectController::class, 'update'])
            ->name('subjects.update');

        Route::patch('/subjects/{subject}/status', [SubjectController::class, 'toggleStatus'])
            ->name('subjects.status');

        // Section Management

        Route::get('/sections', [SectionController::class, 'index'])
            ->name('sections.index');

        Route::get('/sections/create', [SectionController::class, 'create'])
            ->name('sections.create');

        Route::post('/sections', [SectionController::class, 'store'])
            ->name('sections.store');

        Route::get('/sections/{section}/edit', [SectionController::class, 'edit'])
            ->name('sections.edit');

        Route::put('/sections/{section}', [SectionController::class, 'update'])
            ->name('sections.update');

        Route::patch('/sections/{section}/status', [SectionController::class, 'toggleStatus'])
            ->name('sections.status');

        // Teacher Assignment Management

        Route::get('/teacher-assignments', [TeacherAssignmentController::class, 'index'])
            ->name('teacher-assignments.index');

        Route::get('/teacher-assignments/create', [TeacherAssignmentController::class, 'create'])
            ->name('teacher-assignments.create');

        Route::post('/teacher-assignments', [TeacherAssignmentController::class, 'store'])
            ->name('teacher-assignments.store');

        Route::delete('/teacher-assignments/{teacherAssignment}', [TeacherAssignmentController::class, 'destroy'])
            ->name('teacher-assignments.destroy');

        // Adviser Assignment Management

        Route::get('/adviser-assignments', [AdviserAssignmentController::class, 'index'])
            ->name('adviser-assignments.index');

        Route::get('/adviser-assignments/create', [AdviserAssignmentController::class, 'create'])
            ->name('adviser-assignments.create');

        Route::post('/adviser-assignments', [AdviserAssignmentController::class, 'store'])
            ->name('adviser-assignments.store');

        Route::delete('/adviser-assignments/{adviserAssignment}', [AdviserAssignmentController::class, 'destroy'])
            ->name('adviser-assignments.destroy');

        // Admin Section Grade Review

        Route::get('/admin/section-submissions', [SectionSubmissionController::class, 'adminIndex'])
            ->name('admin.section-submissions.index');

        Route::get('/admin/section-submissions/{sectionSubmission}', [SectionSubmissionController::class, 'adminShow'])
            ->name('admin.section-submissions.show');

        Route::post('/admin/section-submissions/{sectionSubmission}/review', [SectionSubmissionController::class, 'adminReview'])
            ->name('admin.section-submissions.review');

        // Deadline Management

        Route::get('/deadlines', [DeadlineController::class, 'index'])
            ->name('deadlines.index');

        Route::get('/deadlines/create', [DeadlineController::class, 'create'])
            ->name('deadlines.create');

        Route::post('/deadlines', [DeadlineController::class, 'store'])
            ->name('deadlines.store');

        Route::get('/deadlines/{deadline}/edit', [DeadlineController::class, 'edit'])
            ->name('deadlines.edit');

        Route::put('/deadlines/{deadline}', [DeadlineController::class, 'update'])
            ->name('deadlines.update');

        Route::delete('/deadlines/{deadline}', [DeadlineController::class, 'destroy'])
            ->name('deadlines.destroy');
    });

    // STUDENT MANAGEMENT - ADMIN AND ADVISER

    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    Route::get('/students/create', [StudentController::class, 'create'])
        ->name('students.create');

    Route::post('/students', [StudentController::class, 'store'])
        ->name('students.store');

    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
        ->name('students.edit');

    Route::put('/students/{student}', [StudentController::class, 'update'])
        ->name('students.update');

    Route::delete('/students/{student}', [StudentController::class, 'destroy'])
        ->name('students.destroy');

    // ADVISER SECTION SUBMISSION

    Route::middleware('role:adviser')
        ->prefix('adviser')
        ->name('adviser.')
        ->group(function () {

            Route::get('/sections', [SectionSubmissionController::class, 'index'])
                ->name('sections.index');

            Route::get('/sections/{section}/periods/{gradingPeriod}', [SectionSubmissionController::class, 'show'])
                ->name('sections.show');

            Route::post('/sections/{section}/periods/{gradingPeriod}/submit', [SectionSubmissionController::class, 'submit'])
                ->name('sections.submit');
        });

    // GRADE SHEET MANAGEMENT - SUBJECT TEACHERS AND ADVISERS

    Route::middleware('role:subject_teacher,adviser')->group(function () {

        Route::get('/grades', [GradeSheetController::class, 'index'])
            ->name('grades.index');

        Route::get('/grades/create', [GradeSheetController::class, 'create'])
            ->name('grades.create');

        Route::post('/grades', [GradeSheetController::class, 'store'])
            ->name('grades.store');

        Route::get('/grades/{gradeSheet}', [GradeSheetController::class, 'show'])
            ->name('grades.show');

        Route::put('/grades/{gradeSheet}/draft', [GradeSheetController::class, 'saveDraft'])
            ->name('grades.draft');

        Route::post('/grades/{gradeSheet}/submit', [GradeSheetController::class, 'submit'])
            ->name('grades.submit');
    });
});
