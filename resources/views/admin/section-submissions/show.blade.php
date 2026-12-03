
@extends('layouts.app')

@section('title', 'Review Section Grades')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Review Section Grades</h2>
            <p class="text-muted mb-0">
                Review submitted grades before approving or returning them.
            </p>
        </div>

        <a href="{{ route('admin.section-submissions.index') }}"
           class="btn btn-outline-secondary">
            Back to Submissions
        </a>
    </div>

    {{-- Section Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Submission Information</h5>

            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted">Section</small>
                    <div class="fw-semibold">
                        {{ $sectionSubmission->section->name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Grade Level</small>
                    <div class="fw-semibold">
                        Grade {{ $sectionSubmission->section->grade_level }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Strand</small>
                    <div class="fw-semibold">
                        {{ $sectionSubmission->section->strand }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Grading Period</small>
                    <div class="fw-semibold">
                        {{ $sectionSubmission->gradingPeriod->name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Academic Year</small>
                    <div class="fw-semibold">
                        {{ $sectionSubmission->academicYear->name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Adviser</small>
                    <div class="fw-semibold">
                        {{ $sectionSubmission->adviser->name }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Date Submitted</small>
                    <div class="fw-semibold">
                        {{ $sectionSubmission->submitted_at
                            ? $sectionSubmission->submitted_at->format('M d, Y h:i A')
                            : '—' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <small class="text-muted">Submission Status</small>
                    <div>
                        <span class="badge bg-warning text-dark">
                            {{ $sectionSubmission->status }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Subject Grade Sheets --}}
    <h5 class="fw-bold mb-3">Submitted Subject Grades</h5>

    @forelse($gradeSheets as $sheet)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $sheet->subject->name }}
                        </h6>

                        <small class="text-muted">
                            Subject Code: {{ $sheet->subject->code }}
                            | Teacher: {{ $sheet->teacher->name }}
                        </small>
                    </div>

                    <span class="badge bg-success">
                        {{ $sheet->status }}
                    </span>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Student Number</th>
                                <th>Student Name</th>
                                <th>Final Grade</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($sheet->entries as $entry)
                                <tr>
                                    <td>
                                        {{ $entry->student->student_number ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $entry->student->full_name
                                            ?? trim(
                                                ($entry->student->first_name ?? '') . ' ' .
                                                ($entry->student->middle_name ?? '') . ' ' .
                                                ($entry->student->last_name ?? '')
                                            ) }}
                                    </td>

                                    <td class="fw-bold">
                                        {{ $entry->final_grade !== null
                                            ? number_format((float) $entry->final_grade, 2)
                                            : '—' }}
                                    </td>

                                    <td>
                                        {{ $entry->remarks ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        No student grades found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-warning">
            No subject grade sheets were found for this submission.
        </div>
    @endforelse

    {{-- Administrator Review --}}
    @if($sectionSubmission->status === 'SUBMITTED')
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold mb-2">Administrator Decision</h5>

                <p class="text-muted">
                    Approve the complete section submission or return it
                    to the Adviser with remarks for correction.
                </p>

                <form method="POST"
                      action="{{ route('admin.section-submissions.review', $sectionSubmission) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="remarks" class="form-label fw-semibold">
                            Review Remarks
                        </label>

                        <textarea
                            name="remarks"
                            id="remarks"
                            rows="4"
                            class="form-control"
                            placeholder="Enter remarks here. Remarks are required when returning a submission."
                        >{{ old('remarks') }}</textarea>

                        @error('remarks')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    @error('decision')
                        <div class="text-danger small mb-2">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="d-flex flex-wrap gap-2">
                        <button
                            type="submit"
                            name="decision"
                            value="approve"
                            class="btn btn-success"
                            onclick="return confirm('Are you sure you want to approve all grades in this section?')"
                        >
                            Approve Section Grades
                        </button>

                        <button
                            type="submit"
                            name="decision"
                            value="return"
                            class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to return this section submission to the Adviser?')"
                        >
                            Return to Adviser
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold">Review Completed</h5>

                <p class="mb-1">
                    Status: <strong>{{ $sectionSubmission->status }}</strong>
                </p>

                <p class="mb-1">
                    Reviewed by:
                    {{ $sectionSubmission->reviewer->name ?? '—' }}
                </p>

                <p class="mb-0">
                    Remarks:
                    {{ $sectionSubmission->review_remarks ?? 'None' }}
                </p>
            </div>
        </div>
    @endif

</div>
@endsection
