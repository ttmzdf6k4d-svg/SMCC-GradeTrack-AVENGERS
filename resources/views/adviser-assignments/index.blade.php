
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Adviser Assignment Management</h2>
            <p class="text-muted mb-0">Assign advisers to Senior High School sections.</p>
        </div>

        <a href="{{ route('adviser-assignments.create') }}" class="btn btn-primary">
            + Assign Adviser
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            @if($assignments->isEmpty())
                <div class="text-center py-5">
                    <h5 class="text-muted">No adviser assignments yet.</h5>
                    <p class="text-muted">Create an assignment to connect an adviser to a section.</p>

                    <a href="{{ route('adviser-assignments.create') }}"
                       class="btn btn-primary">
                        Assign an Adviser
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Adviser</th>
                                <th>Section</th>
                                <th>Grade Level</th>
                                <th>Strand</th>
                                <th>Academic Year</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($assignments as $assignment)
                                <tr>
                                    <td>{{ $assignment->id }}</td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $assignment->adviser->name ?? 'Unavailable Adviser' }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $assignment->adviser->email ?? '' }}
                                        </small>
                                    </td>

                                    <td>{{ $assignment->section->name ?? 'Unavailable Section' }}</td>

                                    <td>
                                        Grade {{ $assignment->section->grade_level ?? '—' }}
                                    </td>

                                    <td>{{ $assignment->section->strand ?? '—' }}</td>

                                    <td>
                                        {{ $assignment->academicYear->name ?? '—' }}
                                    </td>

                                    <td class="text-center">
                                        <form action="{{ route('adviser-assignments.destroy', $assignment->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to remove this adviser assignment?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Remove
                                            </button>
                                        </form>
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
@endsection
