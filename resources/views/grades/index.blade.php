
@extends('layouts.app')

@section('title', 'My Grade Sheets')
@section('heading', 'My Grade Sheets')

@section('content')

<div class="card stat-card p-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="mb-1">Grade Sheet Records</h5>
            <p class="muted small mb-0">
                Manage your assigned subject grade sheets.
            </p>
        </div>

        <a href="{{ route('grades.create') }}" class="btn btn-primary">
            + Create Grade Sheet
        </a>
    </div>

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Sheet #</th>
                    <th>Grading Period</th>
                    <th>Section</th>
                    <th>Subject</th>
                    <th>Academic Year</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse($sheets as $sheet)

                    <tr>
                        <td>{{ $sheet->id }}</td>

                        <td>
                            {{ $sheet->gradingPeriod->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $sheet->section->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $sheet->subject->name ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $sheet->academicYear->name ?? 'N/A' }}
                        </td>

                        <td>
                            @php
                                $statusClass = match($sheet->status) {
                                    'DRAFT' => 'secondary',
                                    'SUBMITTED' => 'primary',
                                    'APPROVED' => 'success',
                                    'RETURNED' => 'danger',
                                    default => 'secondary',
                                };
                            @endphp

                            <span class="badge text-bg-{{ $statusClass }}">
                                {{ $sheet->status }}
                            </span>
                        </td>

                        <td>
                            <a
                                href="{{ route('grades.show', $sheet) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Open
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            No grade sheets created yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{ $sheets->links() }}

</div>

@endsection
