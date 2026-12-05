
@extends('layouts.app')

@section('title', 'Grade Sheet')
@section('heading', 'Grade Sheet #' . $gradeSheet->id)

@section('content')

@php
    $normalEditing = in_array($gradeSheet->status, ['DRAFT', 'RETURNED'], true);

    $canSave = !$readOnly && (
        $normalEditing ||
        ($gradeSheet->status === 'APPROVED' && $hasEditableStudents)
    );

    $canSubmit = !$readOnly && (
        $normalEditing ||
        ($gradeSheet->status === 'APPROVED' && $hasAdditionalEntries)
    );
@endphp

<div class="card stat-card p-4 mb-4">

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h5 class="mb-1">
                {{ $gradeSheet->subject->name ?? 'Subject' }}
            </h5>

            <p class="muted mb-1">
                Section: {{ $gradeSheet->section->name ?? 'N/A' }}
                · Grade {{ $gradeSheet->section->grade_level ?? 'N/A' }}
            </p>

            <p class="muted mb-0">
                Grading Period: {{ $gradeSheet->gradingPeriod->name ?? 'N/A' }}
                · Academic Year: {{ $gradeSheet->academicYear->name ?? 'N/A' }}
            </p>
        </div>

        <span class="badge text-bg-secondary">
            {{ $gradeSheet->status }}
        </span>
    </div>

    @if($gradeSheet->status === 'APPROVED')
        <div class="alert alert-info mt-3 mb-0">
            <strong>Approved Grade Sheet:</strong>
            Previously approved student grades are locked.
            Only students added after the approval can receive additional grades.
        </div>
    @endif

    @if($gradeSheet->review_remarks)
        <div class="alert alert-warning mt-3 mb-0">
            <strong>Reviewer's Remarks:</strong>
            {{ $gradeSheet->review_remarks }}
        </div>
    @endif

</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please check the following:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card stat-card p-4">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h5 class="mb-1">Student Final Grades</h5>
            <p class="muted small mb-0">
                Enter one final grade from 0 to 100 for each student.
            </p>
        </div>

        <span class="badge text-bg-info">
            {{ $students->count() }} Students
        </span>
    </div>

    @if($students->isEmpty())

        <div class="alert alert-warning">
            No enrolled students were found in this section for this academic year.
        </div>

    @else

        <form method="POST" action="{{ route('grades.draft', $gradeSheet) }}">
            @csrf
            @method('PUT')

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 150px;">Student Number</th>
                            <th style="min-width: 250px;">Student Name</th>
                            <th style="min-width: 180px;">Final Grade</th>
                            <th style="min-width: 150px;">Remarks</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($students as $student)

                            @php
                                $entry = $entries->get($student->id);
                                $savedGrade = $entry?->final_grade;

                                $isAdditionalEntry = $gradeSheet->status === 'APPROVED'
                                    && $entry
                                    && $gradeSheet->reviewed_at
                                    && $entry->created_at
                                    && $entry->created_at->greaterThanOrEqualTo($gradeSheet->reviewed_at);

                                $canEditStudent = !$readOnly && (
                                    $normalEditing ||
                                    (
                                        $gradeSheet->status === 'APPROVED'
                                        && (!$entry || $isAdditionalEntry)
                                    )
                                );
                            @endphp

                            <tr>
                                <td>{{ $student->student_number }}</td>

                                <td>
                                    {{ $student->full_name }}

                                    @if($isAdditionalEntry)
                                        <span class="badge text-bg-info ms-1">
                                            Additional Grade
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($canEditStudent)

                                        <input
                                            type="number"
                                            name="grades[{{ $student->id }}]"
                                            class="form-control"
                                            min="0"
                                            max="100"
                                            step="0.01"
                                            value="{{ old('grades.' . $student->id, $savedGrade) }}"
                                            placeholder="Enter grade"
                                        >

                                    @else

                                        {{ $savedGrade !== null ? number_format((float) $savedGrade, 2) : '—' }}

                                    @endif
                                </td>

                                <td>
                                    @if($savedGrade !== null)
                                        @if((float) $savedGrade >= 75)
                                            <span class="badge text-bg-success">Passed</span>
                                        @else
                                            <span class="badge text-bg-danger">Failed</span>
                                        @endif
                                    @else
                                        <span class="text-secondary">Not graded</span>
                                    @endif
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            @if($canSave)

                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary">
                        Back
                    </a>

                    <button type="submit" class="btn btn-primary">
                        {{ $gradeSheet->status === 'APPROVED' ? 'Save Additional Grades' : 'Save Draft' }}
                    </button>

                </div>

            @endif

        </form>

    @endif

</div>

@if($canSubmit && $students->isNotEmpty())

    <div class="card stat-card p-4 mt-4">

        <h5 class="mb-2">
            {{ $gradeSheet->status === 'APPROVED' ? 'Submit Additional Student Grades' : 'Submit Grade Sheet' }}
        </h5>

        <p class="muted">
            @if($gradeSheet->status === 'APPROVED')
                Submit the additional grades for newly added students to the Adviser.
                Previously approved student grades will remain unchanged.
            @else
                Make sure every enrolled student has a valid final grade
                before submitting this grade sheet to the Adviser.
            @endif
        </p>

        <form
            method="POST"
            action="{{ route('grades.submit', $gradeSheet) }}"
            onsubmit="return confirm('Are you sure you want to submit these grades to the Adviser?');"
        >
            @csrf

            <button type="submit" class="btn btn-success">
                {{ $gradeSheet->status === 'APPROVED' ? 'Submit Additional Grades to Adviser' : 'Submit to Adviser' }}
            </button>
        </form>

    </div>

@endif

@endsection
