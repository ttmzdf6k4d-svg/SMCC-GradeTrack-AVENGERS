
@extends('layouts.app')

@section('heading', 'Section Management')

@section('content')

<div class="card p-4 shadow-sm border-0 rounded-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Sections</h5>
            <p class="text-muted mb-0">
                Manage Senior High School sections.
            </p>
        </div>

        <a href="{{ route('sections.create') }}" class="btn btn-primary">
            + Add Section
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Section Name</th>
                    <th>Grade Level</th>
                    <th>Strand</th>
                    <th>Academic Year</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($sections as $section)
                    <tr>
                        <td>{{ $section->name }}</td>

                        <td>Grade {{ $section->grade_level }}</td>

                        <td>{{ $section->strand }}</td>

                        <td>
                            {{ $section->academicYear->name ?? 'N/A' }}
                        </td>

                        <td>
                            @if($section->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('sections.edit', $section->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            <form action="{{ route('sections.status', $section->id) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to change this section status?');">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-secondary">
                                    {{ $section->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            No sections have been added yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $sections->links() }}
    </div>

</div>

@endsection
