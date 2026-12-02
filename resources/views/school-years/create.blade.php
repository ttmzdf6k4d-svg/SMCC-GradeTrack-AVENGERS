@extends('layouts.app')

@section('heading', 'Add School Year')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <h5 class="fw-bold mb-1">Create School Year</h5>
    <p class="text-secondary mb-4">
        Enter the academic year details below.
    </p>

    <form method="POST" action="{{ route('school-years.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">School Year</label>
            <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Example: 2026-2027"
                value="{{ old('name') }}"
                required
            >
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Start Date</label>
                <input
                    type="date"
                    name="start_date"
                    class="form-control"
                    value="{{ old('start_date') }}"
                    required
                >
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">End Date</label>
                <input
                    type="date"
                    name="end_date"
                    class="form-control"
                    value="{{ old('end_date') }}"
                    required
                >
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                Save School Year
            </button>

            <a href="{{ route('school-years.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection