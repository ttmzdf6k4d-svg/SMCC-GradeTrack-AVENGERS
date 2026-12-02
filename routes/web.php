
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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

});

});
