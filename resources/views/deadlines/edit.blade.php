
@extends('layouts.app')

@section('title', 'Edit Deadline')
@section('heading', 'Edit Submission Deadline')

@section('content')

<div class="card stat-card">
    <div class="card-body p-4">

        <form action="{{ route('deadlines.update', $deadline) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Academic Year</label>

                    <select name="academic_year_id" id="academic_year_id"
                        class="form-select" required>
                        <option value="">Select Academic Year</option>

                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}"
                                {{ old('academic_year_id', $deadline->academic_year_id) == $year->id ? 'selected' : '' }}>
                                {{ $year->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Grading Period</label>

                    <select name="grading_period_id" id="grading_period_id"
                        class="form-select" required>
                        <option value="">Select Grading Period</option>

                        @foreach($gradingPeriods as $period)
                            <option
                                value="{{ $period->id }}"
                                data-year="{{ $period->academic_year_id }}"
                                data-grade="{{ $period->grade_level }}"
                                {{ old('grading_period_id', $deadline->grading_period_id) == $period->id ? 'selected' : '' }}
                            >
                                Grade {{ $period->grade_level }} -
                                {{ $period->name }}
                                ({{ $period->academicYear->name ?? 'N/A' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Section
                        <span class="text-muted fw-normal">(Optional)</span>
                    </label>

                    <select name="section_id" id="section_id" class="form-select">
                        <option value="">All Sections</option>

                        @foreach($sections as $section)
                            <option
                                value="{{ $section->id }}"
                                data-year="{{ $section->academic_year_id }}"
                                data-grade="{{ $section->grade_level }}"
                                data-strand="{{ $section->strand }}"
                                {{ old('section_id', $deadline->section_id) == $section->id ? 'selected' : '' }}
                            >
                                Grade {{ $section->grade_level }} -
                                {{ $section->name }}
                                ({{ $section->strand }})
                            </option>
                        @endforeach
                    </select>

                    <div class="form-text">
                        Leave blank to apply the deadline to all sections.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Subject
                        <span class="text-muted fw-normal">(Optional)</span>
                    </label>

                    <select name="subject_id" id="subject_id" class="form-select">
                        <option value="">All Subjects</option>

                        @foreach($subjects as $subject)
                            <option
                                value="{{ $subject->id }}"
                                data-year="{{ $subject->academic_year_id }}"
                                data-grade="{{ $subject->grade_level }}"
                                data-strand="{{ $subject->strand }}"
                                {{ old('subject_id', $deadline->subject_id) == $subject->id ? 'selected' : '' }}
                            >
                                {{ $subject->code }} -
                                {{ $subject->name }}
                                (Grade {{ $subject->grade_level }})
                            </option>
                        @endforeach
                    </select>

                    <div class="form-text">
                        Select a section first to create a subject-specific deadline.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Due Date and Time</label>

                    <input
                        type="datetime-local"
                        name="due_at"
                        class="form-control"
                        value="{{ old('due_at', $deadline->due_at->format('Y-m-d\TH:i')) }}"
                        required
                    >
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('deadlines.index') }}"
                    class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Deadline
                </button>
            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const yearSelect = document.getElementById('academic_year_id');
    const periodSelect = document.getElementById('grading_period_id');
    const sectionSelect = document.getElementById('section_id');
    const subjectSelect = document.getElementById('subject_id');

    function filterOptions(select, yearId, gradeLevel = null, strand = null) {
        Array.from(select.options).forEach(option => {
            if (!option.value) {
                option.hidden = false;
                return;
            }

            const matchesYear = option.dataset.year === yearId;
            const matchesGrade = !gradeLevel ||
                option.dataset.grade === gradeLevel;
            const matchesStrand = !strand ||
                option.dataset.strand === strand;

            option.hidden = !(matchesYear && matchesGrade && matchesStrand);

            if (option.hidden && option.selected) {
                select.value = '';
            }
        });
    }

    function updateFilters() {
        const yearId = yearSelect.value;

        filterOptions(periodSelect, yearId);
        filterOptions(sectionSelect, yearId);

        const selectedPeriod = periodSelect.options[periodSelect.selectedIndex];
        const gradeLevel = selectedPeriod?.dataset.grade || null;

        filterOptions(sectionSelect, yearId, gradeLevel);

        const selectedSection = sectionSelect.options[sectionSelect.selectedIndex];
        const strand = selectedSection?.dataset.strand || null;

        filterOptions(subjectSelect, yearId, gradeLevel, strand);
    }

    yearSelect.addEventListener('change', function () {
        periodSelect.value = '';
        sectionSelect.value = '';
        subjectSelect.value = '';
        updateFilters();
    });

    periodSelect.addEventListener('change', function () {
        sectionSelect.value = '';
        subjectSelect.value = '';
        updateFilters();
    });

    sectionSelect.addEventListener('change', function () {
        subjectSelect.value = '';
        updateFilters();
    });

    updateFilters();
});
</script>

@endsection
