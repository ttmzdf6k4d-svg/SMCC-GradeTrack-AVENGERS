
@extends('layouts.app')

@section('heading', 'Edit Grading Period')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="mb-4">
        <h5 class="fw-bold mb-1">Edit Grading Period</h5>
        <p class="text-secondary mb-0">
            Update the academic period details.
        </p>
    </div>

    <form action="{{ route('grading-periods.update', $gradingPeriod) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Academic Year --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Academic Year</label>
            <select name="academic_year_id" class="form-select" required>
                @foreach($schoolYears as $schoolYear)
                    <option value="{{ $schoolYear->id }}"
                        {{ old('academic_year_id', $gradingPeriod->academic_year_id) == $schoolYear->id ? 'selected' : '' }}>
                        {{ $schoolYear->name }}
                    </option>
                @endforeach
            </select>
            @error('academic_year_id')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        {{-- Grade Level --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Grade Level</label>
            <select name="grade_level" id="grade_level" class="form-select" required>
                <option value="11"
                    {{ old('grade_level', $gradingPeriod->grade_level) == 11 ? 'selected' : '' }}>
                    Grade 11
                </option>
                <option value="12"
                    {{ old('grade_level', $gradingPeriod->grade_level) == 12 ? 'selected' : '' }}>
                    Grade 12
                </option>
            </select>
            @error('grade_level')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        {{-- Grading Period --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Grading Period</label>
            <select name="name" id="grading_period" class="form-select" required>
                <option value="">Select Grading Period</option>
            </select>
            @error('name')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        {{-- Dates --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Start Date</label>
                <input
                    type="date"
                    name="starts_at"
                    class="form-control"
                    value="{{ old('starts_at', $gradingPeriod->starts_at?->format('Y-m-d')) }}"
                >
                @error('starts_at')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">End Date</label>
                <input
                    type="date"
                    name="ends_at"
                    class="form-control"
                    value="{{ old('ends_at', $gradingPeriod->ends_at?->format('Y-m-d')) }}"
                >
                @error('ends_at')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Buttons --}}
        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                Update Grading Period
            </button>

            <a href="{{ route('grading-periods.index') }}" class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

{{-- Automatically change grading periods based on grade level --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const gradeLevel = document.getElementById('grade_level');
    const gradingPeriod = document.getElementById('grading_period');

    const savedPeriod = @json(old('name', $gradingPeriod->name));

    function updatePeriods() {

        const grade = gradeLevel.value;

        gradingPeriod.innerHTML = '<option value="">Select Grading Period</option>';

        let periods = [];

        if (grade === '11') {
            periods = [
                '1st Trimester',
                '2nd Trimester',
                '3rd Trimester'
            ];
        } else if (grade === '12') {
            periods = [
                '1st Semester',
                '2nd Semester'
            ];
        }

        periods.forEach(function (period) {

            const option = document.createElement('option');

            option.value = period;
            option.textContent = period;

            if (period === savedPeriod) {
                option.selected = true;
            }

            gradingPeriod.appendChild(option);

        });
    }

    gradeLevel.addEventListener('change', updatePeriods);

    updatePeriods();

});
</script>

@endsection
