
@extends('layouts.app')

@section('heading', 'Add Subject')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Add New Subject</h5>
        <p class="text-muted mb-0">Enter the subject information below.</p>
    </div>

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Subject Code</label>
            <input
                type="text"
                name="code"
                class="form-control @error('code') is-invalid @enderror"
                value="{{ old('code') }}"
                placeholder="Example: STEM-MATH"
                required
            >
            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Subject Name</label>
            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                placeholder="Enter subject name"
                required
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Grade Level</label>
            <select
                name="grade_level"
                class="form-select @error('grade_level') is-invalid @enderror"
                required
            >
                <option value="">Select Grade Level</option>
                <option value="11" {{ old('grade_level') == '11' ? 'selected' : '' }}>Grade 11</option>
                <option value="12" {{ old('grade_level') == '12' ? 'selected' : '' }}>Grade 12</option>
            </select>
            @error('grade_level')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Strand</label>
            <select
                name="strand"
                class="form-select @error('strand') is-invalid @enderror"
                required
            >
                <option value="">Select Strand</option>

                @foreach($strands as $strand)
                    <option
                        value="{{ $strand }}"
                        {{ old('strand') == $strand ? 'selected' : '' }}
                    >
                        {{ $strand }}
                    </option>
                @endforeach
            </select>
            @error('strand')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Academic Year</label>
            <select
                name="academic_year_id"
                class="form-select @error('academic_year_id') is-invalid @enderror"
                required
            >
                <option value="">Select Academic Year</option>

                @foreach($schoolYears as $schoolYear)
                    <option
                        value="{{ $schoolYear->id }}"
                        {{ old('academic_year_id') == $schoolYear->id ? 'selected' : '' }}
                    >
                        {{ $schoolYear->name }}
                    </option>
                @endforeach
            </select>
            @error('academic_year_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="{{ route('subjects.index') }}" class="btn btn-light">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Save Subject
            </button>
        </div>

    </form>

</div>

@endsection
