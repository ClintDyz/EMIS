@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'Notifications')
@section('breadcrumb')
    @include('partials.breadcrumb', ['crumbs' => [['label' => 'System'], ['label' => 'Notifications']]])
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <span><i class="fas fa-bell me-2 text-primary"></i>Notification List</span>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:30px"></th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $notification)
                    <tr class="{{ $notification->read_at ? '' : 'fw-bold' }}">
                        <td class="text-center">
                            <i class="fas fa-circle" style="font-size:.4rem;color:{{ $notification->read_at ? '#adb5bd' : 'var(--primary)' }}"></i>
                        </td>
                        <td>{{ $notification->message }}</td>
                        <td><span class="badge bg-light text-dark">{{ ucfirst($notification->type) }}</span></td>
                        <td>{{ $notification->created_at->format('M d, Y H:i') }}</td>
                        <td>
                            @if($notification->read_at)
                                <span class="badge bg-secondary">Read</span>
                            @else
                                <span class="badge bg-primary">Unread</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">
                        <i class="fas fa-bell fa-2x d-block mb-2" style="opacity:.3"></i>
                        No notifications.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($notifications->hasPages())
    <div class="card-footer">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection
