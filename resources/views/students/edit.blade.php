
@extends('layouts.app')

@section('title', 'Edit Student')
@section('heading', 'Edit Student')

@section('content')

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">Edit Student Record</h5>
        <p class="text-muted mb-4">
            Update the student's information and section assignment.
        </p>

        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Student Number</label>
                    <input
                        type="text"
                        name="student_number"
                        class="form-control"
                        value="{{ old('student_number', $student->student_number) }}"
                        required
                    >
                    @error('student_number')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">First Name</label>
                    <input
                        type="text"
                        name="first_name"
                        class="form-control"
                        value="{{ old('first_name', $student->first_name) }}"
                        required
                    >
                    @error('first_name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Middle Name</label>
                    <input
                        type="text"
                        name="middle_name"
                        class="form-control"
                        value="{{ old('middle_name', $student->middle_name) }}"
                    >
                    @error('middle_name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Last Name</label>
                    <input
                        type="text"
                        name="last_name"
                        class="form-control"
                        value="{{ old('last_name', $student->last_name) }}"
                        required
                    >
                    @error('last_name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Student Status</label>
                    <select name="enrollment_status" class="form-select" required>
                        @foreach(['enrolled' => 'Enrolled', 'inactive' => 'Inactive', 'transferred' => 'Transferred', 'graduated' => 'Graduated'] as $value => $label)
                            <option
                                value="{{ $value }}"
                                {{ old('enrollment_status', $student->enrollment_status) === $value ? 'selected' : '' }}
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('enrollment_status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Section</label>

                    <select name="section_id" id="section_id" class="form-select" required>
                        <option value="">Select Section</option>

                        @foreach($assignments as $section)
                            <option
                                value="{{ $section->id }}"
                                data-academic-year="{{ $section->academic_year_id }}"
                                {{ old('section_id', $currentEnrollment?->section_id) == $section->id ? 'selected' : '' }}
                            >
                                Grade {{ $section->grade_level }} - {{ $section->strand }} - {{ $section->name }}
                                ({{ $section->academicYear?->name ?? 'No academic year' }})
                            </option>
                        @endforeach
                    </select>

                    @error('section_id')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    @if($assignments->isEmpty())
                        <div class="text-danger small mt-1">
                            No sections are currently assigned or available to you.
                        </div>
                    @endif
                </div>

                <input
                    type="hidden"
                    name="academic_year_id"
                    id="academic_year_id"
                    value="{{ old('academic_year_id', $currentEnrollment?->academic_year_id) }}"
                >

                @error('academic_year_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>

            <div class="d-flex gap-2 mt-4">
                <button
                    type="submit"
                    class="btn btn-primary"
                    {{ $assignments->isEmpty() ? 'disabled' : '' }}
                >
                    Update Student
                </button>

                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>
</div>

<script>
    const sectionSelect = document.getElementById('section_id');
    const academicYearInput = document.getElementById('academic_year_id');

    function updateAcademicYear() {
        const selectedOption = sectionSelect.options[sectionSelect.selectedIndex];

        if (selectedOption.dataset.academicYear) {
            academicYearInput.value = selectedOption.dataset.academicYear;
        }
    }

    sectionSelect.addEventListener('change', updateAcademicYear);
    updateAcademicYear();
</script>

@endsection
