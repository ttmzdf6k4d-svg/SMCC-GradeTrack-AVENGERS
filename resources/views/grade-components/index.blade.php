
@extends('layouts.app')

@section('title', 'Grade Components')
@section('heading', 'Grade Component Management')

@section('content')

<div class="card stat-card p-4 mb-4">

    <div class="mb-3">
        <h5 class="mb-1">{{ $gradingPeriod->name }}</h5>
        <p class="muted mb-0">
            Grade {{ $gradingPeriod->grade_level }}
            · Academic Year {{ $gradingPeriod->academicYear->name ?? 'N/A' }}
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-3 rounded bg-light">
                <div class="small muted">Total Weight</div>
                <h4 class="mb-0">{{ number_format($totalWeight, 2) }}%</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 rounded bg-light">
                <div class="small muted">Number of Components</div>
                <h4 class="mb-0">{{ $components->count() }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="p-3 rounded bg-light">
                <div class="small muted">Remaining Weight</div>
                <h4 class="mb-0">{{ number_format(100 - $totalWeight, 2) }}%</h4>
            </div>
        </div>
    </div>

    @if(abs((float) $totalWeight - 100) < 0.01)
        <div class="alert alert-success">
            Component weights total 100%. This grading period is ready for grade submission.
        </div>
    @else
        <div class="alert alert-warning">
            Component weights must total exactly 100% before teachers can submit their grade sheets.
        </div>
    @endif

</div>

<div class="card stat-card p-4 mb-4">

    <h5 class="mb-3">Add Grading Component</h5>

    <form method="POST" action="{{ route('grade-components.store', $gradingPeriod) }}">
        @csrf

        <div class="row g-3">

            <div class="col-md-7">
                <label class="form-label fw-semibold">Component Name</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Example: Written Works"
                    value="{{ old('name') }}"
                    maxlength="100"
                    required
                >
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Weight (%)</label>
                <input
                    type="number"
                    name="weight"
                    class="form-control"
                    min="0.01"
                    max="100"
                    step="0.01"
                    value="{{ old('weight') }}"
                    placeholder="Example: 30"
                    required
                >
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    Add
                </button>
            </div>

        </div>
    </form>

</div>

<div class="card stat-card p-4">

    <h5 class="mb-3">Configured Components</h5>

    <div class="table-responsive">
        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Component</th>
                    <th style="width: 150px;">Weight (%)</th>
                    <th style="width: 250px;">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($components as $component)

                    <tr>
                        <form
                            method="POST"
                            action="{{ route('grade-components.update', [$gradingPeriod, $component]) }}"
                        >
                            @csrf
                            @method('PUT')

                            <td>
                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="{{ $component->name }}"
                                    maxlength="100"
                                    required
                                >
                            </td>

                            <td>
                                <input
                                    type="number"
                                    name="weight"
                                    class="form-control"
                                    value="{{ $component->weight }}"
                                    min="0.01"
                                    max="100"
                                    step="0.01"
                                    required
                                >
                            </td>

                            <td>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    Save Changes
                                </button>
                        </form>

                                <form
                                    method="POST"
                                    action="{{ route('grade-components.destroy', [$gradingPeriod, $component]) }}"
                                    class="d-inline"
                                    onsubmit="return confirm('Delete this grading component?');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center text-secondary py-4">
                            No grading components have been configured yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="mt-3">
        <a href="{{ route('grading-periods.index') }}" class="btn btn-outline-secondary">
            Back to Grading Periods
        </a>
    </div>

</div>

@endsection
