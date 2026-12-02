@extends('layouts.app')

@section('heading', 'User Management')

@section('content')

<div class="card p-4 shadow-sm">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5>SMCC Personnel Accounts</h5>
            <p class="text-secondary mb-0">
                Manage administrators, advisers, and subject teachers.
            </p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Add User
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $person)

                    <tr>
                        <td>
    {{ $person->name }}

    <a href="{{ route('users.edit', $person->id) }}"
       class="btn btn-sm btn-outline-primary ms-2">
        Edit
    </a>
</td>
                        <td>{{ $person->email }}</td>
                        <td>{{ ucfirst($person->role) }}</td>

                       <td>
    @if($person->is_active)
        <span class="badge bg-success">Active</span>
    @else
        <span class="badge bg-danger">Inactive</span>
    @endif

    <form method="POST"
          action="{{ route('users.status', $person->id) }}"
          class="d-inline">
        @csrf
        @method('PATCH')

        @if($person->is_active)
            <button type="submit" class="btn btn-sm btn-outline-danger ms-2"
                    onclick="return confirm('Deactivate this account?')">
                Deactivate
            </button>
        @else
            <button type="submit" class="btn btn-sm btn-outline-success ms-2"
                    onclick="return confirm('Activate this account?')">
                Activate
            </button>
        @endif
    </form>
</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No accounts found.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
