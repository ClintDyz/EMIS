@extends('layouts.app')
@section('title', 'Audit Log Detail')
@section('page-title', 'Audit Log Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'System', 'route' => 'audit-logs.index'], ['label' => 'Audit Logs', 'route' => 'audit-logs.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-info-circle me-2 text-primary"></i>Audit Log Detail</span>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th style="width:140px">ID</th><td class="font-monospace small">{{ $auditLog->id }}</td></tr>
                    <tr><th>User</th><td>{{ $auditLog->user->full_name ?? 'System' }}</td></tr>
                    <tr><th>Action</th><td><span class="badge bg-primary">{{ ucfirst($auditLog->action) }}</span></td></tr>
                    <tr><th>Module</th><td>{{ $auditLog->module ?? 'N/A' }}</td></tr>
                    <tr><th>Description</th><td>{{ $auditLog->description ?? 'N/A' }}</td></tr>
                    <tr><th>IP Address</th><td>{{ $auditLog->ip_address ?? 'N/A' }}</td></tr>
                    <tr><th>User Agent</th><td class="small text-muted">{{ $auditLog->user_agent ?? 'N/A' }}</td></tr>
                    <tr><th>Date</th><td>{{ $auditLog->created_at->format('F d, Y H:i:s') }}</td></tr>
                </table>
                <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
            </div>
        </div>
    </div>
</div>
@endsection
