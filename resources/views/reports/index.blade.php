
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Grade Reports</h2>
            <p class="text-muted mb-0">
                View and print approved Senior High School grade reports.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            @if($submissions->isEmpty())
                <div class="text-center py-5">
                    <h5 class="text-muted">No approved reports available</h5>
                    <p class="text-muted mb-0">
                        Reports will appear here after the Administrator approves a section's grades.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Academic Year</th>
                                <th>Grade Level</th>
                                <th>Section</th>
                                <th>Grading Period</th>
                                <th>Adviser</th>
                                <th>Approved Date</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($submissions as $submission)
                                <tr>
                                    <td>
                                        {{ $submission->academicYear->name ?? '—' }}
                                    </td>
                                    <td>
                                        Grade {{ $submission->section->grade_level ?? '—' }}
                                    </td>
                                    <td>
                                        {{ $submission->section->name ?? '—' }}
                                    </td>
                                    <td>
                                        {{ $submission->gradingPeriod->name ?? '—' }}
                                    </td>
                                    <td>
                                        {{ $submission->adviser->name ?? '—' }}
                                    </td>
                                    <td>
                                        {{ $submission->reviewed_at
                                            ? $submission->reviewed_at->format('M d, Y')
                                            : '—' }}
                                    </td>
                                    <td class="text-end">
                                        <a
                                            href="{{ route('reports.show', $submission->id) }}"
                                            class="btn btn-sm btn-primary"
                                        >
                                            View Report
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $submissions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
