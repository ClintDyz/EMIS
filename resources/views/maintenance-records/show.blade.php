@extends('layouts.app')
@section('title', 'Maintenance Record Detail')
@section('page-title', 'Maintenance Record Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance', 'route' => 'maintenance-records.index'], ['label' => 'Records', 'route' => 'maintenance-records.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-10">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Maintenance Record Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:180px">Equipment</th><td>{{ $record->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>Maintenance Date</th><td>{{ $record->maintenance_date }}</td></tr>
                <tr><th>Maintenance Type</th><td><span class="badge bg-{{ $record->maintenance_type == 'preventive' ? 'primary' : ($record->maintenance_type == 'corrective' ? 'warning' : 'info') }}">{{ ucfirst($record->maintenance_type) }}</span></td></tr>
                <tr><th>Technician</th><td>{{ $record->technician }}</td></tr>
                <tr><th>Cost</th><td>@if($record->cost) ₱{{ number_format($record->cost, 2) }} @else N/A @endif</td></tr>
                <tr><th>Findings</th><td>{{ $record->findings ?? 'N/A' }}</td></tr>
                <tr><th>Action Taken</th><td>{{ $record->action_taken ?? 'N/A' }}</td></tr>
                <tr><th>Next Schedule</th><td>{{ $record->next_schedule ?? 'N/A' }}</td></tr>
                <tr><th>Attachment</th><td>@if($record->attachment_path)<a href="{{ Storage::url($record->attachment_path) }}" target="_blank" class="text-decoration-none"><i class="fas fa-download me-1"></i>Download</a>@else <span class="text-muted">N/A</span>@endif</td></tr>
                <tr><th>Remarks</th><td>{{ $record->remarks ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('maintenance-records.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
