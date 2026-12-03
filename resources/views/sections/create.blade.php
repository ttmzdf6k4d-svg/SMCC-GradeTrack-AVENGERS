
@extends('layouts.app')

@section('heading', 'Add Section')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Add New Section</h5>
        <p class="text-muted mb-0">
            Create a Senior High School section.
        </p>
    </div>

    <form action="{{ route('sections.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Section Name</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                placeholder="Example: STEM 11-A"
                required
            >
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Grade Level</label>
            <select name="grade_level" class="form-select" required>
                <option value="">Select Grade Level</option>
                <option value="11" {{ old('grade_level') == '11' ? 'selected' : '' }}>
                    Grade 11
                </option>
                <option value="12" {{ old('grade_level') == '12' ? 'selected' : '' }}>
                    Grade 12
                </option>
            </select>
            @error('grade_level')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Strand</label>
            <select name="strand" class="form-select" required>
                <option value="">Select Strand</option>

                @foreach($strands as $strand)
                    <option value="{{ $strand }}"
                        {{ old('strand') == $strand ? 'selected' : '' }}>
                        {{ $strand }}
                    </option>
                @endforeach
            </select>
            @error('strand')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Academic Year</label>
            <select name="academic_year_id" class="form-select" required>
                <option value="">Select Academic Year</option>

                @foreach($academicYears as $academicYear)
                    <option value="{{ $academicYear->id }}"
                        {{ old('academic_year_id') == $academicYear->id ? 'selected' : '' }}>
                        {{ $academicYear->name }}
                    </option>
                @endforeach
            </select>
            @error('academic_year_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <input type="hidden" name="is_active" value="0">

        <div class="form-check mb-4">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="form-check-input"
                id="is_active"
                {{ old('is_active', '1') == '1' ? 'checked' : '' }}
            >
            <label class="form-check-label" for="is_active">
                Active Section
            </label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Save Section
            </button>

            <a href="{{ route('sections.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
