
@extends('layouts.app')

@section('heading', ucfirst(str_replace('_', ' ', $user->role)) . ' Dashboard')

@section('content')

<div class="p-4 rounded-4 mb-4 text-white" style="background:#17105d">
    <div class="small text-white-50">GRADE SUBMISSION OVERVIEW</div>

    <h4 class="mt-1">Welcome, {{ $user->name }}</h4>

    <p class="mb-0 text-white-50">
        Monitor quarterly grade sheets and submission progress.
    </p>
</div>

<div class="row g-3 mb-4">

    @foreach([
        'total' => 'Grade Sheets',
        'draft' => 'Draft',
        'submitted' => 'Submitted',
        'approved' => 'Approved',
        'returned' => 'Returned'
    ] as $key => $label)

        <div class="col-6 col-lg">
            <div class="card stat-card p-3 h-100">
                <div class="small muted">{{ $label }}</div>
                <div class="display-6 fw-semibold">
                    {{ $counts[$key] }}
                </div>
            </div>
        </div>

    @endforeach

</div>

@if($user->role === 'admin')

    <div class="card stat-card p-4">
        <h5>Administration</h5>

        <p class="muted mb-0">
            Management screens for school years, students, teachers,
            sections, subjects, assignments, grading policies, and
            deadlines will be developed in upcoming milestones.
        </p>
    </div>

@elseif($user->role === 'adviser')

    <div class="card stat-card p-4">
        <h5>Assigned Advisory Sections</h5>

        <p class="muted mb-0">
            You can monitor grade sheets for your assigned sections.
            Access to other sections is restricted.
        </p>
    </div>

@else

    <div class="card stat-card p-4">
        <h5>My Teaching Assignments</h5>

        <div class="row">

            <div class="col-md-6">
                <span class="muted">Assigned Subjects</span>
                <div class="h3">{{ $assignedSubjects }}</div>
            </div>

            <div class="col-md-6">
                <span class="muted">Assigned Sections</span>
                <div class="h3">{{ $assignedSections }}</div>
            </div>

        </div>

        <p class="text-muted mt-3 mb-0">
            Grade sheet management will be available in a future update.
        </p>
    </div>

@endif

@endsection
