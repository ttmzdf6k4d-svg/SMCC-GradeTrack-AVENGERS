
@extends('layouts.app')

@section('title', 'Deadline Management')
@section('heading', 'Deadline Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Submission Deadlines</h4>
        <p class="text-muted mb-0">
            Manage grade submission deadlines for Senior High School.
        </p>
    </div>

    <a href="{{ route('deadlines.create') }}" class="btn btn-primary">
        + Create Deadline
    </a>
</div>

<div class="card stat-card">
    <div class="card-body">

        @if($deadlines->count() > 0)

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Academic Year</th>
                            <th>Grade Level</th>
                            <th>Grading Period</th>
                            <th>Coverage</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($deadlines as $deadline)

                            @php
                                $isOverdue = $deadline->due_at->isPast();
                                $isDueSoon = !$isOverdue &&
                                    $deadline->due_at->diffInHours(now()) <= 24;
                            @endphp

                            <tr>
                                <td>
                                    {{ $deadline->academicYear->name ?? 'N/A' }}
                                </td>

                                <td>
                                    Grade {{ $deadline->gradingPeriod->grade_level ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $deadline->gradingPeriod->name ?? 'N/A' }}
                                </td>

                                <td>
                                    @if($deadline->subject)
                                        <strong>{{ $deadline->subject->name }}</strong>
                                        <div class="small text-muted">
                                            {{ $deadline->section->name ?? 'N/A' }}
                                        </div>
                                    @elseif($deadline->section)
                                        <strong>{{ $deadline->section->name }}</strong>
                                        <div class="small text-muted">All subjects</div>
                                    @else
                                        <strong>All sections</strong>
                                        <div class="small text-muted">All subjects</div>
                                    @endif
                                </td>

                                <td>
                                    {{ $deadline->due_at->format('M d, Y') }}
                                    <div class="small text-muted">
                                        {{ $deadline->due_at->format('h:i A') }}
                                    </div>
                                </td>

                                <td>
                                    @if($isOverdue)
                                        <span class="badge bg-danger">Overdue</span>
                                    @elseif($isDueSoon)
                                        <span class="badge bg-warning text-dark">Due Soon</span>
                                    @else
                                        <span class="badge bg-success">Upcoming</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a
                                            href="{{ route('deadlines.edit', $deadline) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('deadlines.destroy', $deadline) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this deadline?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $deadlines->links() }}
            </div>

        @else

            <div class="text-center py-5">
                <h5>No deadlines created yet.</h5>

                <p class="text-muted">
                    Create a deadline to start monitoring grade submissions.
                </p>

                <a href="{{ route('deadlines.create') }}" class="btn btn-primary">
                    Create First Deadline
                </a>
            </div>

        @endif

    </div>
</div>

@endsection
