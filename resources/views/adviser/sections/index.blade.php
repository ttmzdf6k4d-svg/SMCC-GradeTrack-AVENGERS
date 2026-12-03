
@extends('layouts.app')

@section('title', 'My Advisory Sections')
@section('heading', 'My Advisory Sections')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">My Advisory Sections</h2>
            <p class="text-muted mb-0">
                Monitor subject grade sheets and submit section grades to the Admin.
            </p>
        </div>
    </div>

    @if($assignments->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <h5 class="fw-bold">No Assigned Advisory Sections</h5>
                <p class="text-muted mb-0">
                    You do not have any advisory sections assigned yet.
                    Please contact the administrator.
                </p>
            </div>
        </div>
    @else

        <div class="row g-4">

            @foreach($assignments as $assignment)

                <div class="col-12">
                    <div class="card border-0 shadow-sm">

                        <div class="card-body p-4">

                            <div class="d-flex flex-wrap justify-content-between align-items-start mb-3">

                                <div>
                                    <h4 class="fw-bold mb-1">
                                        {{ $assignment->section->name }}
                                    </h4>

                                    <p class="text-muted mb-1">
                                        Grade {{ $assignment->section->grade_level }}
                                        · {{ $assignment->section->strand }}
                                    </p>

                                    <small class="text-muted">
                                        Academic Year:
                                        {{ $assignment->academicYear->name }}
                                    </small>
                                </div>

                                <span class="badge bg-primary">
                                    Adviser
                                </span>

                            </div>

                            <hr>

                            <h6 class="fw-bold mb-3">Grading Periods</h6>

                            @if($assignment->gradingPeriods->isEmpty())
                                <div class="alert alert-warning mb-0">
                                    No grading periods have been configured for this section.
                                </div>
                            @else

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">

                                        <thead class="table-light">
                                            <tr>
                                                <th>Grading Period</th>
                                                <th>Submission Status</th>
                                                <th class="text-end">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach($assignment->gradingPeriods as $period)

                                                @php
                                                    $status = $period->sectionSubmission->status ?? 'DRAFT';

                                                    $badgeClass = match($status) {
                                                        'SUBMITTED' => 'bg-primary',
                                                        'APPROVED' => 'bg-success',
                                                        'RETURNED' => 'bg-danger',
                                                        default => 'bg-secondary',
                                                    };
                                                @endphp

                                                <tr>

                                                    <td class="fw-semibold">
                                                        {{ $period->name }}
                                                    </td>

                                                    <td>
                                                        <span class="badge {{ $badgeClass }}">
                                                            {{ $status }}
                                                        </span>
                                                    </td>

                                                    <td class="text-end">
                                                        <a
                                                            href="{{ route('adviser.sections.show', [
                                                                'section' => $assignment->section_id,
                                                                'gradingPeriod' => $period->id
                                                            ]) }}"
                                                            class="btn btn-sm btn-outline-primary"
                                                        >
                                                            Review Grades
                                                        </a>
                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>
                                </div>

                            @endif

                        </div>
                    </div>
                </div>

            @endforeach

        </div>

    @endif

</div>
@endsection
