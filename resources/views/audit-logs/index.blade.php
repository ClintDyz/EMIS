@extends('layouts.app')
@section('title', 'Audit Logs')
@section('page-title', 'Audit Logs')
@section('breadcrumb')
    @include('partials.breadcrumb', ['crumbs' => [['label' => 'System'], ['label' => 'Audit Logs']]])
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <span><i class="fas fa-history me-2 text-primary"></i>Audit Trail</span>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th>Description</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($auditLogs as $log)
                    <tr>
                        <td class="fw-medium">{{ $log->user->full_name ?? 'System' }}</td>
                        <td>
                            @php
                                $actionColors = ['create'=>'success', 'update'=>'info', 'delete'=>'danger', 'view'=>'secondary'];
                            @endphp
                            <span class="badge bg-{{ $actionColors[$log->action] ?? 'secondary' }}">{{ ucfirst($log->action) }}</span>
                        </td>
                        <td>{{ $log->module ?? 'N/A' }}</td>
                        <td class="text-muted small">{{ Str::limit($log->description ?? 'N/A', 60) }}</td>
                        <td style="white-space:nowrap">{{ $log->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">
                        <i class="fas fa-history fa-2x d-block mb-2" style="opacity:.3"></i>
                        No audit logs.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($auditLogs->hasPages())
    <div class="card-footer">
        {{ $auditLogs->links() }}
    </div>
    @endif
</div>
@endsection
