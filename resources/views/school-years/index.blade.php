@extends('layouts.app')

@section('heading', 'School Year Management')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">School Years</h5>
            <p class="text-secondary mb-0">
                Manage Senior High School academic years.
            </p>
        </div>

        <a href="{{ route('school-years.create') }}" class="btn btn-primary">
            + Add School Year
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>School Year</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($schoolYears as $schoolYear)
                    <tr>
                        <td class="fw-semibold">
                            {{ $schoolYear->name }}
                        </td>

                        <td>
                            {{ $schoolYear->start_date->format('M d, Y') }}
                        </td>

                        <td>
                            {{ $schoolYear->end_date->format('M d, Y') }}
                        </td>

                        <td>
                            @if($schoolYear->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">
                            No school years have been added yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection