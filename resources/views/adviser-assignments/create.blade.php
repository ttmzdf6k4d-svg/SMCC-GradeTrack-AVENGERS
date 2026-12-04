
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('adviser-assignments.index') }}"
           class="text-decoration-none">
            &larr; Back to Adviser Assignments
        </a>

        <h2 class="fw-bold mt-3 mb-1">Assign Adviser to Section</h2>
        <p class="text-muted mb-0">
            Select an adviser, section, and corresponding academic year.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="{{ route('adviser-assignments.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="adviser_id" class="form-label fw-semibold">
                        Adviser
                    </label>

                    <select name="adviser_id"
                            id="adviser_id"
                            class="form-select"
                            required>
                        <option value="">Select Adviser</option>

                        @foreach($advisers as $adviser)
                            <option value="{{ $adviser->id }}"
                                {{ old('adviser_id') == $adviser->id ? 'selected' : '' }}>
                                {{ $adviser->name }} ({{ $adviser->email }})
                            </option>
                        @endforeach
                    </select>

                    @if($advisers->isEmpty())
                        <small class="text-danger">
                            No active Adviser accounts found. Create an Adviser account first.
                        </small>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="academic_year_id" class="form-label fw-semibold">
                        Academic Year
                    </label>

                    <select name="academic_year_id"
                            id="academic_year_id"
                            class="form-select"
                            required>
                        <option value="">Select Academic Year</option>

                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}"
                                {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                {{ $year->name }}
                                {{ $year->is_active ? '(Active)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="section_id" class="form-label fw-semibold">
                        Section
                    </label>

                    <select name="section_id"
                            id="section_id"
                            class="form-select"
                            required>
                        <option value="">Select Section</option>

                        @foreach($sections as $section)
                            <option value="{{ $section->id }}"
                                    data-year="{{ $section->academic_year_id }}"
                                {{ old('section_id') == $section->id ? 'selected' : '' }}>
                                {{ $section->name }}
                                — Grade {{ $section->grade_level }}
                                — {{ $section->strand }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Only sections belonging to the selected academic year can be assigned.
                    </small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn btn-primary"
                            {{ $advisers->isEmpty() || $sections->isEmpty() || $academicYears->isEmpty() ? 'disabled' : '' }}>
                        Save Adviser Assignment
                    </button>

                    <a href="{{ route('adviser-assignments.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const yearSelect = document.getElementById('academic_year_id');
    const sectionSelect = document.getElementById('section_id');

    function filterSections() {
        const selectedYear = yearSelect.value;

        Array.from(sectionSelect.options).forEach(function (option) {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            option.hidden = selectedYear !== '' &&
                option.dataset.year !== selectedYear;
        });

        const selectedOption = sectionSelect.options[sectionSelect.selectedIndex];

        if (selectedOption && selectedOption.value && selectedOption.hidden) {
            sectionSelect.value = '';
        }
    }

    yearSelect.addEventListener('change', filterSections);

    filterSections();
});
</script>
@endsection

