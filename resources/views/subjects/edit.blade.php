
@extends('layouts.app')

@section('heading', 'Edit Subject')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Edit Subject</h5>
        <p class="text-muted mb-0">Update the subject information below.</p>
    </div>

    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Subject Code</label>
            <input
                type="text"
                name="code"
                class="form-control @error('code') is-invalid @enderror"
                value="{{ old('code', $subject->code) }}"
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
                value="{{ old('name', $subject->name) }}"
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
                <option value="11" {{ old('grade_level', $subject->grade_level) == '11' ? 'selected' : '' }}>Grade 11</option>
                <option value="12" {{ old('grade_level', $subject->grade_level) == '12' ? 'selected' : '' }}>Grade 12</option>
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
                        {{ old('strand', $subject->strand) == $strand ? 'selected' : '' }}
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
                @foreach($schoolYears as $schoolYear)
                    <option
                        value="{{ $schoolYear->id }}"
                        {{ old('academic_year_id', $subject->academic_year_id) == $schoolYear->id ? 'selected' : '' }}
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
                Update Subject
            </button>
        </div>

    </form>

</div>

@endsection
