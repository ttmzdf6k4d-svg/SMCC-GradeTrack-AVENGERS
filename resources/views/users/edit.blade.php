
@extends('layouts.app')

@section('heading', 'Edit User')

@section('content')
<div class="card p-4 shadow-sm">
    <h5>Edit Personnel Account</h5>
    <p class="text-secondary">Update this user's information.</p>

    <form method="POST" action="{{ route('users.update', $person->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $person->name) }}" required>
            @error('name')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $person->email) }}" required>
            @error('email')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select" required>
                <option value="admin" @selected($person->role === 'admin')>Administrator</option>
                <option value="adviser" @selected($person->role === 'adviser')>Adviser</option>
                <option value="subject_teacher" @selected($person->role === 'subject_teacher')>Subject Teacher</option>
            </select>
            @error('role')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
