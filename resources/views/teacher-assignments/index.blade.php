
@extends('layouts.app')

@section('title', 'Teacher Assignments')
@section('heading', 'Teacher Assignment Management')

@section('content')

<div class="card stat-card p-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h5 class="mb-1">Teaching Assignments</h5>
            <p class="muted small mb-0">
                Manage subject and section assignments for teachers.
            </p>
        </div>

        <a href="{{ route('teacher-assignments.create') }}" class="btn btn-primary">
            + Assign Teacher
        </a>
    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Teacher</th>
                    <th>Subject</th>
                    <th>Section</th>
                    <th>Grade Level</th>
                    <th>Academic Year</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($assignments as $assignment)

                    <tr>
                        <td>
                            <strong>{{ $assignment->teacher->name ?? 'N/A' }}</strong>
                        </td>

                        <td>
                            {{ $assignment->subject->name ?? 'N/A' }}
                            <div class="small muted">
                                {{ $assignment->subject->code ?? '' }}
                            </div>
                        </td>

                        <td>
                            {{ $assignment->section->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $assignment->section->grade_level ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $assignment->academicYear->name ?? 'N/A' }}
                        </td>

                        <td>
                            <form
                                method="POST"
                                action="{{ route('teacher-assignments.destroy', $assignment) }}"
                                onsubmit="return confirm('Remove this teacher assignment?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Remove
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            No teacher assignments have been created yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
