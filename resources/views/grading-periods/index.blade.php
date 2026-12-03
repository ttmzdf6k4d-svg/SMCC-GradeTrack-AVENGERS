
@extends('layouts.app')

@section('title', 'Grading Period Management')
@section('heading', 'Grading Period Management')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Grading Periods</h5>
            <p class="text-secondary mb-0">
                Manage grading periods for Senior High School.
            </p>
        </div>

        <a href="{{ route('grading-periods.create') }}" class="btn btn-primary">
            + Add Grading Period
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Academic Year</th>
                    <th>Grade Level</th>
                    <th>Grading Period</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($gradingPeriods as $period)

                    <tr>
                        <td>
                            {{ $period->academicYear->name ?? 'N/A' }}
                        </td>

                        <td>
                            Grade {{ $period->grade_level }}
                        </td>

                        <td class="fw-semibold">
                            {{ $period->name }}
                        </td>

                        <td>
                            {{ $period->starts_at?->format('M d, Y') ?? 'Not set' }}
                        </td>

                        <td>
                            {{ $period->ends_at?->format('M d, Y') ?? 'Not set' }}
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-1">

                                <a
                                    href="{{ route('grade-components.index', $period) }}"
                                    class="btn btn-sm btn-success"
                                >
                                    Manage Components
                                </a>

                                <a
                                    href="{{ route('grading-periods.edit', $period) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('grading-periods.destroy', $period) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this grading period?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-secondary py-4">
                            No grading periods have been added yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection
