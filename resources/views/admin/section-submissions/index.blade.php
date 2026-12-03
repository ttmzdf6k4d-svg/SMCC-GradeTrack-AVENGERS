@extends('layouts.app')

@section('title', 'Section Grade Review')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Section Grade Review</h2>
            <p class="text-muted mb-0">
                Review grade submissions forwarded by Advisers.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if($sectionSubmissions->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Section</th>
                                <th>Grade Level</th>
                                <th>Grading Period</th>
                                <th>Academic Year</th>
                                <th>Adviser</th>
                                <th>Date Submitted</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($sectionSubmissions as $submission)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $submission->section->name }}
                                    </td>

                                    <td>
                                        Grade {{ $submission->section->grade_level }}
                                    </td>

                                    <td>
                                        {{ $submission->gradingPeriod->name }}
                                    </td>

                                    <td>
                                        {{ $submission->academicYear->name }}
                                    </td>

                                    <td>
                                        {{ $submission->adviser->name }}
                                    </td>

                                    <td>
                                        {{ $submission->submitted_at
                                            ? $submission->submitted_at->format('M d, Y h:i A')
                                            : '—' }}
                                    </td>

                                    <td>
                                        <a
                                            href="{{ route('admin.section-submissions.show', $submission) }}"
                                            class="btn btn-sm btn-primary"
                                        >
                                            Review Grades
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $sectionSubmissions->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <h5 class="fw-semibold">No submissions for review</h5>
                    <p class="text-muted mb-0">
                        Section submissions from Advisers will appear here.
                    </p>
                </div>
            @endif

        </div>
    </div>

</div>
@endsection