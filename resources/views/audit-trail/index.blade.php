
@extends('layouts.app')

@section('title', 'Submission History')
@section('heading', 'Submission History and Audit Trail')

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <h5 class="fw-bold mb-1">Activity Records</h5>
        <p class="text-muted mb-0">
            Track grade sheet submissions, section reviews, approvals,
            returns, and recorded user activities.
        </p>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">History Log</h5>
                <small class="text-muted">
                    {{ $history->count() }} record(s) displayed
                </small>
            </div>
        </div>

        @if($history->isEmpty())

            <div class="text-center py-5">
                <h6 class="text-muted">No history records found.</h6>
                <p class="text-muted small mb-0">
                    Submission and review activities will appear here.
                </p>
            </div>

        @else

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Date and Time</th>
                            <th>Activity Type</th>
                            <th>Section</th>
                            <th>Subject</th>
                            <th>Grading Period</th>
                            <th>Performed By</th>
                            <th>Status Change</th>
                            <th>Remarks / Details</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($history as $record)

                            @php
                                $status = strtoupper($record['new_status'] ?? '');

                                $badgeClass = match($status) {
                                    'APPROVED' => 'bg-success',
                                    'RETURNED' => 'bg-danger',
                                    'SUBMITTED' => 'bg-primary',
                                    'DRAFT' => 'bg-secondary',
                                    default => 'bg-dark',
                                };
                            @endphp

                            <tr>
                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($record['created_at'])->format('M d, Y') }}
                                    <div class="small text-muted">
                                        {{ \Carbon\Carbon::parse($record['created_at'])->format('h:i A') }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $record['record_type'] }}
                                    </span>
                                </td>

                                <td>{{ $record['section'] }}</td>

                                <td>{{ $record['subject'] }}</td>

                                <td>{{ $record['period'] }}</td>

                                <td>{{ $record['actor'] }}</td>

                                <td>
                                    <div class="small text-muted">
                                        {{ $record['previous_status'] }}
                                    </div>

                                    <span class="badge {{ $badgeClass }}">
                                        {{ $record['new_status'] }}
                                    </span>
                                </td>

                                <td style="min-width: 180px;">
                                    {{ $record['remarks'] ?: '—' }}
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

        @endif

    </div>
</div>

@endsection
