
@extends('layouts.app')

@section('title', 'Grade Sheet')
@section('heading', 'Grade Sheet #' . $gradeSheet->id)

@section('content')

@php
    $canEdit = in_array($gradeSheet->status, ['DRAFT', 'RETURNED']);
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
                            @endphp

                            <tr>
                                <td>{{ $student->student_number }}</td>

                                <td>{{ $student->full_name }}</td>

                                <td>
                                    @if($canEdit)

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

            @if($canEdit)

                <div class="d-flex justify-content-end gap-2 mt-3">

                    <a href="{{ route('grades.index') }}" class="btn btn-outline-secondary">
                        Back
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Save Draft
                    </button>

                </div>

            @endif

        </form>

    @endif

</div>

@if($canEdit && $students->isNotEmpty())

    <div class="card stat-card p-4 mt-4">

        <h5 class="mb-2">Submit Grade Sheet</h5>

        <p class="muted">
            Make sure every enrolled student has a valid final grade
            before submitting this grade sheet to the Adviser.
        </p>

        <form
            method="POST"
            action="{{ route('grades.submit', $gradeSheet) }}"
            onsubmit="return confirm('Are you sure you want to submit this grade sheet?');"
        >
            @csrf

            <button type="submit" class="btn btn-success">
                Submit to Adviser
            </button>
        </form>

    </div>

@endif

@endsection
