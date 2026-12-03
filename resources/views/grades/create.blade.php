
@extends('layouts.app')

@section('title', 'Create Grade Sheet')
@section('heading', 'Create Grade Sheet')

@section('content')

<div class="card stat-card p-4">
    <h5 class="mb-1">Select Teaching Assignment</h5>
    <p class="muted mb-4">
        Choose your assigned subject, section, and grading period.
    </p>

    @forelse($assignments as $assignment)

        <div class="border rounded-3 p-3 mb-3">

            <div class="mb-3">
                <h5 class="mb-1">
                    {{ $assignment->subject->name ?? 'Subject unavailable' }}
                </h5>

                <div class="muted small">
                    Subject Code: {{ $assignment->subject->code ?? 'N/A' }}
                </div>

                <div class="mt-2">
                    <strong>Section:</strong>
                    {{ $assignment->section->name }}
                    <span class="text-secondary">
                        (Grade {{ $assignment->section->grade_level }}
                        - {{ $assignment->section->strand }})
                    </span>
                </div>

                <div class="small muted">
                    Academic Year:
                    {{ $assignment->academicYear->name ?? 'N/A' }}
                </div>
            </div>

            @if($assignment->availablePeriods->isEmpty())

                <div class="alert alert-warning mb-0">
                    No grading periods are configured for this assignment.
                </div>

            @else

                <form method="POST" action="{{ route('grades.store') }}">
                    @csrf

                    <input
                        type="hidden"
                        name="teacher_assignment_id"
                        value="{{ $assignment->id }}"
                    >

                    <label class="form-label fw-semibold">
                        Grading Period
                    </label>

                    <div class="d-flex gap-2 flex-wrap">

                        <select
                            name="grading_period_id"
                            class="form-select"
                            required
                            style="max-width: 300px;"
                        >
                            <option value="">Select grading period</option>

                            @foreach($assignment->availablePeriods as $period)
                                <option value="{{ $period->id }}">
                                    {{ $period->name }}
                                </option>
                            @endforeach

                        </select>

                        <button type="submit" class="btn btn-primary">
                            Open Grade Sheet
                        </button>

                    </div>
                </form>

            @endif

        </div>

    @empty

        <div class="alert alert-info mb-0">
            You currently have no teaching assignments.
            Please contact the administrator.
        </div>

    @endforelse

</div>

@endsection
