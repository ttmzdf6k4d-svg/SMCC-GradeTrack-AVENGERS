
@extends('layouts.app')

@section('title', 'Student Management')
@section('heading', 'Student Management')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">Student Records</h5>
                <p class="text-muted mb-0">
                    Manage Senior High School student records.
                </p>
            </div>

            <a href="{{ route('students.create') }}" class="btn btn-primary">
                + Add Student
            </a>

        </div>

        <form method="GET" action="{{ route('students.index') }}" class="mb-4">
            <div class="input-group">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search student number or name..."
                    value="{{ request('search') }}"
                >

                <button class="btn btn-primary" type="submit">
                    Search
                </button>

                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                    Clear
                </a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Student Number</th>
                        <th>Full Name</th>
                        <th>Section</th>
                        <th>Academic Year</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)

                        @php
                            $enrollment = $student->enrollments->first();
                        @endphp

                        <tr>
                            <td class="fw-semibold">
                                {{ $student->student_number }}
                            </td>

                            <td>
                                {{ $student->full_name }}
                            </td>

                            <td>
                                {{ $enrollment?->section?->name ?? 'Not assigned' }}
                            </td>

                            <td>
                                {{ $enrollment?->academicYear?->name ?? '—' }}
                            </td>

                            <td>
                                @php
                                    $statusColors = [
                                        'enrolled' => 'success',
                                        'inactive' => 'secondary',
                                        'transferred' => 'warning',
                                        'graduated' => 'info',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $statusColors[$student->enrollment_status] ?? 'secondary' }}">
                                    {{ ucfirst($student->enrollment_status) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a
                                    href="{{ route('students.edit', $student) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('students.destroy', $student) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Archive this student record?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Archive
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                No student records found.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $students->links() }}
        </div>

    </div>
</div>

@endsection
