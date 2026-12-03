
@extends('layouts.app')

@section('heading', ucfirst(str_replace('_', ' ', $user->role)) . ' Dashboard')

@section('content')

<div class="p-4 rounded-4 mb-4 text-white" style="background:#17105d">
    <div class="small text-white-50">GRADE SUBMISSION OVERVIEW</div>

    <h4 class="mt-1">Welcome, {{ $user->name }}</h4>

    <p class="mb-0 text-white-50">
        Monitor grade sheets and section submission progress.
    </p>
</div>

{{-- Grade Sheet Statistics --}}
<h5 class="fw-bold mb-3">Grade Sheet Overview</h5>

<div class="row g-3 mb-4">

    @foreach([
        'total' => 'Total Grade Sheets',
        'draft' => 'Draft',
        'submitted' => 'Submitted',
        'approved' => 'Approved',
        'returned' => 'Returned'
    ] as $key => $label)

        <div class="col-6 col-lg">
            <div class="card stat-card p-3 h-100">
                <div class="small muted">{{ $label }}</div>

                <div class="display-6 fw-semibold">
                    {{ $counts[$key] ?? 0 }}
                </div>
            </div>
        </div>

    @endforeach

</div>

{{-- Section Submission Statistics --}}
@if(in_array($user->role, ['admin', 'adviser']))

    <h5 class="fw-bold mb-3">Section Submission Overview</h5>

    <div class="row g-3 mb-4">

        @foreach([
            'total' => 'Total Sections',
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'approved' => 'Approved',
            'returned' => 'Returned'
        ] as $key => $label)

            <div class="col-6 col-lg">
                <div class="card stat-card p-3 h-100">
                    <div class="small muted">{{ $label }}</div>

                    <div class="display-6 fw-semibold">
                        {{ $sectionCounts[$key] ?? 0 }}
                    </div>
                </div>
            </div>

        @endforeach

    </div>

@endif

{{-- Role-Specific Dashboard Content --}}
@if($user->role === 'admin')

    <div class="card stat-card p-4">
        <h5>Administration</h5>

        <p class="muted mb-3">
            Manage academic years, students, teachers, sections,
            subjects, teacher assignments, grading periods, and deadlines.
        </p>

        <a href="{{ route('admin.section-submissions.index') }}"
           class="btn btn-primary">
            Review Section Grades
        </a>
    </div>

@elseif($user->role === 'adviser')

    <div class="card stat-card p-4">
        <h5>Assigned Advisory Sections</h5>

        <p class="muted mb-3">
            Monitor subject grade sheets, check section completeness,
            and submit section grades to the Admin.
        </p>

        <a href="{{ route('adviser.sections.index') }}"
           class="btn btn-primary">
            View My Advisory Sections
        </a>
    </div>

@else

    <div class="card stat-card p-4">
        <h5>My Teaching Assignments</h5>

        <div class="row">

            <div class="col-md-6">
                <span class="muted">Assigned Subjects</span>
                <div class="h3">{{ $assignedSubjects ?? 0 }}</div>
            </div>

            <div class="col-md-6">
                <span class="muted">Assigned Sections</span>
                <div class="h3">{{ $assignedSections ?? 0 }}</div>
            </div>

        </div>

        <a href="{{ route('grades.index') }}"
           class="btn btn-primary mt-3">
            View My Grade Sheets
        </a>
    </div>

@endif

@endsection
