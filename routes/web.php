
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubjectController;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/dashboard', function () {
    return view('dashboard', [
        'user' => auth()->user(),

        'counts' => [
            'total' => 0,
            'draft' => 0,
            'submitted' => 0,
            'approved' => 0,
            'returned' => 0,
        ],

        'assignedSubjects' => 0,
        'assignedSections' => 0,
    ]);
})->name('dashboard');
   

Route::middleware('role:admin')->group(function () {

// Academic Year Management
Route::get('/school-years', function () {
    $schoolYears = \App\Models\AcademicYear::latest()->get();

    return view('school-years.index', compact('schoolYears'));
})->name('school-years.index');

Route::get('/school-years/create', function () {
    return view('school-years.create');
})->name('school-years.create');

Route::post('/school-years', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:academic_years,name'],
        'start_date' => ['required', 'date'],
        'end_date' => ['required', 'date', 'after:start_date'],
    ]);

    \App\Models\AcademicYear::create([
        ...$validated,
        'is_active' => false,
    ]);

    return redirect()->route('school-years.index')
        ->with('success', 'Academic year created successfully.');
})->name('school-years.store');
// Academic Period Management
Route::get('/grading-periods', function () {
    $gradingPeriods = \App\Models\GradingPeriod::with('academicYear')
        ->orderBy('grade_level')
        ->get();

    $schoolYears = \App\Models\AcademicYear::latest()->get();

    return view('grading-periods.index', compact(
        'gradingPeriods',
        'schoolYears'
    ));
})->name('grading-periods.index');
Route::get('/grading-periods/create', function () {
    $schoolYears = \App\Models\AcademicYear::latest()->get();

    return view('grading-periods.create', compact('schoolYears'));
})->name('grading-periods.create');
Route::get('/grading-periods/{gradingPeriod}/edit', function (\App\Models\GradingPeriod $gradingPeriod) {
    $schoolYears = \App\Models\AcademicYear::latest()->get();

    return view('grading-periods.edit', compact(
        'gradingPeriod',
        'schoolYears'
    ));
})->name('grading-periods.edit');

Route::put('/grading-periods/{gradingPeriod}', function (\Illuminate\Http\Request $request, \App\Models\GradingPeriod $gradingPeriod) {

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
            ->withErrors(['name' => 'That grading period does not belong to the selected grade level.'])
            ->withInput();
    }

    $duplicate = \App\Models\GradingPeriod::where('academic_year_id', $validated['academic_year_id'])
        ->where('grade_level', $validated['grade_level'])
        ->where('name', $validated['name'])
        ->where('id', '!=', $gradingPeriod->id)
        ->exists();

    if ($duplicate) {
        return back()
            ->withErrors(['name' => 'This grading period already exists for that academic year and grade level.'])
            ->withInput();
    }

    $gradingPeriod->update($validated);

    return redirect()->route('grading-periods.index')
        ->with('success', 'Grading period updated successfully.');

})->name('grading-periods.update');

Route::delete('/grading-periods/{gradingPeriod}', function (\App\Models\GradingPeriod $gradingPeriod) {

    // Prevent deletion if grade sheets already use this period.
    if ($gradingPeriod->gradeSheets()->exists()) {
        return redirect()->route('grading-periods.index')
            ->with('error', 'This grading period cannot be deleted because grade sheets are already associated with it.');
    }

    $gradingPeriod->delete();

    return redirect()->route('grading-periods.index')
        ->with('success', 'Grading period deleted successfully.');

})->name('grading-periods.destroy');


Route::post('/grading-periods', function (\Illuminate\Http\Request $request) {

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
            ->withErrors(['name' => 'That grading period does not belong to the selected grade level.'])
            ->withInput();
    }

    $exists = \App\Models\GradingPeriod::where('academic_year_id', $validated['academic_year_id'])
        ->where('grade_level', $validated['grade_level'])
        ->where('name', $validated['name'])
        ->exists();

    if ($exists) {
        return back()
            ->withErrors(['name' => 'This grading period already exists for that academic year and grade level.'])
            ->withInput();
    }

    \App\Models\GradingPeriod::create($validated);

    return redirect()->route('grading-periods.index')
        ->with('success', 'Grading period created successfully.');

})->name('grading-periods.store');

    // View all users
    Route::get('/users', function () {
        $users = \App\Models\User::latest()->get();

        return view('users.index', compact('users'));
    })->name('users.index');

    // Show create user form
    Route::get('/users/create', function () {
        return view('users.create');
    })->name('users.create');

Route::get('/users/{user}/edit', function (\App\Models\User $user) {
    return view('users.edit', ['person' => $user]);
})->name('users.edit');

Route::put('/users/{user}', function (\Illuminate\Http\Request $request, \App\Models\User $user) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        'role' => ['required', 'in:admin,adviser,subject_teacher'],
    ]);

    $user->update($validated);

    return redirect()->route('users.index')
        ->with('success', 'User account updated successfully.');
})->name('users.update');

Route::patch('/users/{user}/status', function (\App\Models\User $user) {
    // Prevent the administrator from deactivating their own account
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
    // Save new user
    Route::post('/users', function (\Illuminate\Http\Request $request) {

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:admin,adviser,subject_teacher'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'is_active' => true,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User account created successfully.');

    })->name('users.store');
        // Subject Management
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::patch('/subjects/{subject}/status', [SubjectController::class, 'toggleStatus'])->name('subjects.status');

});

});
