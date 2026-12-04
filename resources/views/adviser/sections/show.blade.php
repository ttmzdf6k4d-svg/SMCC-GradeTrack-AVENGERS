
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    @php
        $hasSubmittedSheets = $assignments->contains(function ($assignment) {
            return $assignment->gradeSheet
                && $assignment->gradeSheet->status === 'SUBMITTED';
        });

        $statusClass = $sectionSubmission
            ? match($sectionSubmission->status) {
                'SUBMITTED' => 'bg-primary',
                'APPROVED' => 'bg-success',
                'RETURNED' => 'bg-danger',
                default => 'bg-secondary',
            }
            : 'bg-secondary';
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Section Grade Review</h2>
            <p class="text-muted mb-0">
                Review submitted subject grades before forwarding them to the Admin.
            </p>
        </div>

        <a href="{{ route('adviser.sections.index') }}"
           class="btn btn-outline-secondary">
            Back to Sections
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h4 class="fw-bold mb-1">
                {{ $section->name }}
            </h4>

            <p class="text-muted mb-1">
                Grade {{ $section->grade_level }}
                · {{ $section->strand }}
            </p>

            <p class="text-muted mb-0">
                Academic Year: {{ $section->academicYear->name ?? 'N/A' }}
                · {{ $gradingPeriod->name }}
            </p>

            @if($sectionSubmission)
                <div class="mt-3">
                    <strong>Section Submission Status:</strong>

                    <span class="badge {{ $statusClass }}">
                        {{ $sectionSubmission->status }}
                    </span>
                </div>

                @if($sectionSubmission->review_remarks)
                    <div class="alert alert-warning mt-3 mb-0">
                        <strong>Admin Remarks:</strong>
                        {{ $sectionSubmission->review_remarks }}
                    </div>
                @endif
            @endif

        </div>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Subject Grade Sheets</h5>
        </div>

        <div class="card-body">

            @if($assignments->isEmpty())

                <div class="alert alert-warning">
                    No subject teacher assignments were found for this section.
                </div>

            @else

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Subject</th>
                                <th>Subject Teacher</th>
                                <th>Grade Sheet Status</th>
                                <th>Students Graded</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($assignments as $assignment)

                                @php
                                    $sheet = $assignment->gradeSheet;
                                    $status = $sheet->status ?? 'NOT CREATED';

                                    $badgeClass = match($status) {
                                        'SUBMITTED' => 'bg-primary',
                                        'APPROVED' => 'bg-success',
                                        'RETURNED' => 'bg-danger',
                                        'DRAFT' => 'bg-secondary',
                                        default => 'bg-warning text-dark',
                                    };

                                    $gradedCount = $sheet
                                        ? $sheet->entries->filter(function ($entry) {
                                            return $entry->final_grade !== null;
                                        })->count()
                                        : 0;
                                @endphp

                                <tr>

                                    <td>
                                        <strong>{{ $assignment->subject->name }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $assignment->subject->code }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $assignment->teacher->name }}
                                    </td>

                                    <td>
                                        <span class="badge {{ $badgeClass }}">
                                            {{ $status }}
                                        </span>

                                        @if($status === 'APPROVED')
                                            <small class="d-block text-success mt-1">
                                                Previously approved and locked
                                            </small>
                                        @elseif($status === 'SUBMITTED')
                                            <small class="d-block text-primary mt-1">
                                                Awaiting Admin review
                                            </small>
                                        @elseif($status === 'RETURNED')
                                            <small class="d-block text-danger mt-1">
                                                Teacher must correct and resubmit
                                            </small>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $gradedCount }}
                                    </td>

                                    <td>
                                        @if($sheet)
                                            <a href="{{ route('grades.show', $sheet->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                View Grade Sheet
                                            </a>
                                        @else
                                            <span class="text-muted small">
                                                Waiting for teacher
                                            </span>
                                        @endif
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>
    </div>

    <div class="d-flex justify-content-end mt-4">

        @if(
            $hasSubmittedSheets &&
            (!$sectionSubmission || in_array($sectionSubmission->status, ['RETURNED', 'APPROVED']))
        )

            <form
                action="{{ route('adviser.sections.submit', [
                    'section' => $section->id,
                    'gradingPeriod' => $gradingPeriod->id
                ]) }}"
                method="POST"
                onsubmit="return confirm('Submit the new or corrected subject grade sheets in this section to the Admin?');"
            >
                @csrf

                <button type="submit" class="btn btn-primary btn-lg">
                    @if($sectionSubmission && $sectionSubmission->status === 'APPROVED')
                        Resubmit Additional Subject Grades to Admin
                    @else
                        Submit Section to Admin
                    @endif
                </button>
            </form>

        @elseif($sectionSubmission && $sectionSubmission->status === 'SUBMITTED')

            <button class="btn btn-secondary btn-lg" disabled>
                Already Submitted to Admin
            </button>

        @elseif($sectionSubmission && $sectionSubmission->status === 'APPROVED')

            <button class="btn btn-success btn-lg" disabled>
                Section Approved — No New Submissions
            </button>

        @else

            <button class="btn btn-secondary btn-lg" disabled>
                Waiting for Subject Teachers to Submit
            </button>

        @endif

    </div>

</div>
@endsection
