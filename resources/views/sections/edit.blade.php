
@extends('layouts.app')

@section('heading', 'Edit Section')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Edit Section</h5>
        <p class="text-muted mb-0">
            Update the section information.
        </p>
    </div>

    <form action="{{ route('sections.update', $section->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Section Name</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name', $section->name) }}"
                required
            >
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Grade Level</label>
            <select name="grade_level" class="form-select" required>
                <option value="11"
                    {{ old('grade_level', $section->grade_level) == '11' ? 'selected' : '' }}>
                    Grade 11
                </option>

                <option value="12"
                    {{ old('grade_level', $section->grade_level) == '12' ? 'selected' : '' }}>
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
                @foreach($strands as $strand)
                    <option value="{{ $strand }}"
                        {{ old('strand', $section->strand) == $strand ? 'selected' : '' }}>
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
                @foreach($academicYears as $academicYear)
                    <option value="{{ $academicYear->id }}"
                        {{ old('academic_year_id', $section->academic_year_id) == $academicYear->id ? 'selected' : '' }}>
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
                {{ old('is_active', $section->is_active ? '1' : '0') == '1' ? 'checked' : '' }}
            >
            <label class="form-check-label" for="is_active">
                Active Section
            </label>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Update Section
            </button>

            <a href="{{ route('sections.index') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection

