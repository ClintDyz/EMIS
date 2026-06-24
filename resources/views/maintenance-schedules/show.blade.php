@extends('layouts.app')
@section('title', 'Schedule Detail')
@section('page-title', 'Schedule Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance', 'route' => 'maintenance-schedules.index'], ['label' => 'Schedules', 'route' => 'maintenance-schedules.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Schedule Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:160px">Equipment</th><td>{{ $schedule->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>Maintenance Type</th><td><span class="badge bg-{{ $schedule->maintenance_type == 'preventive' ? 'primary' : ($schedule->maintenance_type == 'corrective' ? 'warning' : 'info') }}">{{ ucfirst($schedule->maintenance_type) }}</span></td></tr>
                <tr><th>Scheduled Date</th><td>{{ $schedule->scheduled_date }}</td></tr>
                <tr><th>Frequency</th><td>{{ ucfirst($schedule->frequency) ?? 'N/A' }}</td></tr>
                <tr><th>Assigned Technician</th><td>{{ $schedule->assigned_technician ?? 'N/A' }}</td></tr>
                <tr><th>Remarks</th><td>{{ $schedule->remarks ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('maintenance-schedules.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
