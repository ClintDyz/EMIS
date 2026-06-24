@extends('layouts.app')
@section('title', 'Notification Detail')
@section('page-title', 'Notification Detail')
@section('content')
<div class="card">
    <div class="card-body">
        <table class="table table-sm">
            <tr><th>Message</th><td>{{ $notification->message }}</td></tr>
            <tr><th>Type</th><td>{{ ucfirst($notification->type) }}</td></tr>
            <tr><th>Equipment</th><td>{{ $notification->equipment->equipment_name ?? 'N/A' }}</td></tr>
            <tr><th>Status</th><td>{{ $notification->read_at ? 'Read' : 'Unread' }}</td></tr>
            <tr><th>Created</th><td>{{ $notification->created_at->format('Y-m-d H:i') }}</td></tr>
        </table>
        <a href="{{ route('notifications.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
