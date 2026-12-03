
@extends('layouts.app')

@section('title', 'Assign Teacher')
@section('heading', 'Assign Teacher')

@section('content')

<div class="card stat-card p-4">

    <h5 class="mb-1">New Teaching Assignment</h5>

    <p class="muted mb-4">
        Assign a subject teacher to a subject, section, and academic year.
    </p>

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

    <form method="POST" action="{{ route('teacher-assignments.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Subject Teacher</label>

            <select name="teacher_id" class="form-select" required>
                <option value="">Select a teacher</option>

                @foreach($teachers as $teacher)
                    <option
                        value="{{ $teacher->id }}"
                        {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}
                    >
                        {{ $teacher->name }} ({{ $teacher->email }})
                    </option>
                @endforeach

            </select>

            @if($teachers->isEmpty())
                <small class="text-danger">
                    No active subject teacher accounts available.
                </small>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Academic Year</label>

            <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                <option value="">Select academic year</option>

                @foreach($academicYears as $year)
                    <option
                        value="{{ $year->id }}"
                        {{ old('academic_year_id') == $year->id ? 'selected' : '' }}
                    >
                        {{ $year->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Subject</label>

            <select name="subject_id" id="subject_id" class="form-select" required>
                <option value="">Select subject</option>

                @foreach($subjects as $subject)
                    <option
                        value="{{ $subject->id }}"
                        data-year="{{ $subject->academic_year_id }}"
                        data-grade="{{ $subject->grade_level }}"
                        data-strand="{{ $subject->strand }}"
                        {{ old('subject_id') == $subject->id ? 'selected' : '' }}
                    >
                        {{ $subject->code }} - {{ $subject->name }}
                        (Grade {{ $subject->grade_level }} / {{ $subject->strand }})
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Section</label>

            <select name="section_id" id="section_id" class="form-select" required>
                <option value="">Select section</option>

                @foreach($sections as $section)
                    <option
                        value="{{ $section->id }}"
                        data-year="{{ $section->academic_year_id }}"
                        data-grade="{{ $section->grade_level }}"
                        data-strand="{{ $section->strand }}"
                        {{ old('section_id') == $section->id ? 'selected' : '' }}
                    >
                        {{ $section->name }}
                        (Grade {{ $section->grade_level }} / {{ $section->strand }})
                    </option>
                @endforeach

            </select>

            <small class="muted">
                Only compatible subjects and sections can be assigned together.
            </small>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                Save Assignment
            </button>

            <a href="{{ route('teacher-assignments.index') }}" class="btn btn-outline-secondary">
                Cancel
            </a>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const yearSelect = document.getElementById('academic_year_id');
    const subjectSelect = document.getElementById('subject_id');
    const sectionSelect = document.getElementById('section_id');

    function filterOptions() {
        const year = yearSelect.value;
        const subjectOption = subjectSelect.options[subjectSelect.selectedIndex];

        const grade = subjectOption?.dataset.grade || '';
        const strand = subjectOption?.dataset.strand || '';

        Array.from(subjectSelect.options).forEach(option => {
            if (!option.value) return;

            option.hidden = year !== '' && option.dataset.year !== year;
        });

        Array.from(sectionSelect.options).forEach(option => {
            if (!option.value) return;

            const matchesYear = year === '' || option.dataset.year === year;
            const matchesSubject = !grade || (
                option.dataset.grade === grade &&
                option.dataset.strand === strand
            );

            option.hidden = !(matchesYear && matchesSubject);
        });

        if (subjectSelect.selectedOptions[0]?.hidden) {
            subjectSelect.value = '';
        }

        if (sectionSelect.selectedOptions[0]?.hidden) {
            sectionSelect.value = '';
        }
    }

    yearSelect.addEventListener('change', function () {
        subjectSelect.value = '';
        sectionSelect.value = '';
        filterOptions();
    });

    subjectSelect.addEventListener('change', function () {
        sectionSelect.value = '';
        filterOptions();
    });

    filterOptions();
});
</script>

@endsection
