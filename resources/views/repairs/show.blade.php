@extends('layouts.app')
@section('title', 'Repair Detail')
@section('page-title', 'Repair Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance', 'route' => 'repairs.index'], ['label' => 'Repairs', 'route' => 'repairs.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Repair Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:140px">Equipment</th><td>{{ $repair->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>Repair Date</th><td>{{ $repair->repair_date }}</td></tr>
                <tr><th>Description</th><td>{{ $repair->description ?? 'N/A' }}</td></tr>
                <tr><th>Cost</th><td>@if($repair->cost)₱{{ number_format($repair->cost, 2) }}@else N/A @endif</td></tr>
                <tr><th>Repaired By</th><td>{{ $repair->repaired_by ?? 'N/A' }}</td></tr>
                <tr><th>Status</th><td>{!! $repair->status == 'completed' ? '<span class="badge bg-success">Completed</span>' : ($repair->status == 'in-progress' ? '<span class="badge bg-warning text-dark">In Progress</span>' : '<span class="badge bg-secondary">Pending</span>') !!}</td></tr>
            </table>
            <a href="{{ route('repairs.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
