
@extends('layouts.app')

@section('title', 'Notifications')
@section('heading', 'Notifications')

@section('content')

<div class="card stat-card">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="mb-1">Your Notifications</h5>
                <p class="text-muted mb-0">
                    Stay updated on grade submissions and deadlines.
                </p>
            </div>

            @if($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        Mark All as Read
                    </button>
                </form>
            @endif
        </div>

        @forelse($notifications as $notification)

            <div class="border rounded p-3 mb-3
                {{ $notification->read_at ? 'bg-light' : 'border-primary' }}">

                <div class="d-flex justify-content-between align-items-start gap-3">

                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <strong>
                                {{ ucwords(str_replace('_', ' ', $notification->type)) }}
                            </strong>

                            @if(!$notification->read_at)
                                <span class="badge bg-primary">New</span>
                            @endif
                        </div>

                        <p class="mb-2">
                            {{ $notification->data['message'] ?? 'You have a new notification.' }}
                        </p>

                        @if(!empty($notification->data['deadline_at']))
                            <small class="text-muted">
                                Deadline:
                                {{ \Carbon\Carbon::parse($notification->data['deadline_at'])->format('M d, Y h:i A') }}
                            </small>
                        @endif

                        <div class="mt-2">
                            <small class="text-muted">
                                {{ $notification->created_at->format('M d, Y h:i A') }}
                            </small>
                        </div>
                    </div>

                    @if(!$notification->read_at)
                        <form action="{{ route('notifications.read', $notification) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                Mark as Read
                            </button>
                        </form>
                    @else
                        <span class="text-muted small">Read</span>
                    @endif

                </div>
            </div>

        @empty
            <div class="text-center py-5">
                <h5>No Notifications Yet</h5>
                <p class="text-muted mb-0">
                    Your deadline reminders and system updates will appear here.
                </p>
            </div>
        @endforelse

        <div class="mt-3">
            {{ $notifications->links() }}
        </div>

    </div>
</div>

@endsection
