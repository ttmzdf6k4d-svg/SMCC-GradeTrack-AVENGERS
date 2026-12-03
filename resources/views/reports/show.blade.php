
@extends('layouts.app')

@section('content')
<style>
    .report-header {
        border-bottom: 3px solid #17105d;
        padding-bottom: 18px;
        margin-bottom: 24px;
    }

    .report-title {
        color: #17105d;
        font-weight: 800;
    }

    .report-table th {
        background-color: #17105d;
        color: white;
        vertical-align: middle;
    }

    .report-table td {
        vertical-align: middle;
    }

    @media print {
        body {
            background: white !important;
        }

        .sidebar,
        .navbar,
        .no-print,
        footer {
            display: none !important;
        }

        .main-content,
        main,
        .container,
        .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }

        .report-table th {
            background-color: #17105d !important;
            color: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .report-header {
            margin-top: 10px;
        }

        @page {
            size: landscape;
            margin: 12mm;
        }
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h2 class="fw-bold mb-1">Grade Report</h2>
            <p class="text-muted mb-0">Approved section grade record</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                Back to Reports
            </a>

            <button type="button" onclick="window.print()" class="btn btn-primary">
                Print / Save as PDF
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="report-header text-center">
                <h4 class="report-title mb-1">SAINT MICHAEL COLLEGE OF CARAGA</h4>
                <h5 class="fw-bold mb-1">SENIOR HIGH SCHOOL</h5>
                <h5 class="fw-bold mt-3">STUDENT GRADE REPORT</h5>
                <p class="text-muted mb-0">
                    Official record of approved grades
                </p>
            </div>

            <div class="row mb-4">
                <div class="col-md-6 mb-2">
                    <strong>Academic Year:</strong>
                    {{ $sectionSubmission->academicYear->name ?? '—' }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Grading Period:</strong>
                    {{ $sectionSubmission->gradingPeriod->name ?? '—' }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Grade Level:</strong>
                    Grade {{ $sectionSubmission->section->grade_level ?? '—' }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Section:</strong>
                    {{ $sectionSubmission->section->name ?? '—' }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Adviser:</strong>
                    {{ $sectionSubmission->adviser->name ?? '—' }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Approval Date:</strong>
                    {{ $sectionSubmission->reviewed_at
                        ? $sectionSubmission->reviewed_at->format('F d, Y')
                        : '—' }}
                </div>
            </div>

            @if($subjects->isEmpty())
                <div class="alert alert-warning">
                    No subject grade sheets were found for this approved section submission.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered report-table">
                        <thead>
                            <tr>
                                <th style="min-width: 45px;">No.</th>
                                <th style="min-width: 110px;">Student No.</th>
                                <th style="min-width: 200px;">Student Name</th>

                                @foreach($subjects as $subject)
                                    <th class="text-center" style="min-width: 100px;">
                                        {{ $subject->code }}
                                        <br>
                                        <small>{{ $subject->name }}</small>
                                    </th>
                                @endforeach

                                <th class="text-center" style="min-width: 100px;">
                                    General Average
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($reportRows as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $row->student->student_number }}
                                    </td>

                                    <td>
                                        {{ $row->student->full_name }}
                                    </td>

                                    @foreach($subjects as $subject)
                                        <td class="text-center">
                                            @if($row->grades[$subject->id] !== null)
                                                {{ number_format($row->grades[$subject->id], 2) }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                    @endforeach

                                    <td class="text-center fw-bold">
                                        @if($row->average !== null)
                                            {{ number_format($row->average, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $subjects->count() + 4 }}"
                                        class="text-center text-muted py-4">
                                        No students found in this section.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="row mt-5">
                <div class="col-md-6 text-center">
                    <div class="mx-auto" style="width: 75%; border-top: 1px solid #333; padding-top: 8px;">
                        <strong>{{ $sectionSubmission->adviser->name ?? 'Adviser' }}</strong>
                        <div>Class Adviser</div>
                    </div>
                </div>

                <div class="col-md-6 text-center">
                    <div class="mx-auto" style="width: 75%; border-top: 1px solid #333; padding-top: 8px;">
                        <strong>{{ $sectionSubmission->reviewer->name ?? 'Administrator' }}</strong>
                        <div>Reviewed and Approved By</div>
                    </div>
                </div>
            </div>

            <p class="text-center text-muted small mt-5 mb-0">
                Generated by SMCC GradeTrack
            </p>
        </div>
    </div>
</div>
@endsection
