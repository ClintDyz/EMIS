@extends('layouts.app')
@section('title', 'Inspection Detail')
@section('page-title', 'Inspection Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Quality', 'route' => 'inspections.index'], ['label' => 'Inspections', 'route' => 'inspections.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Inspection Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:160px">Equipment</th><td>{{ $inspection->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>Inspection Date</th><td>{{ $inspection->inspection_date }}</td></tr>
                <tr><th>Inspected By</th><td>{{ $inspection->inspected_by ?? 'N/A' }}</td></tr>
                <tr><th>Result</th><td>{!! $inspection->result == 'pass' ? '<span class="badge bg-success">Pass</span>' : ($inspection->result == 'conditional' ? '<span class="badge bg-warning text-dark">Conditional</span>' : '<span class="badge bg-danger">Fail</span>') !!}</td></tr>
                <tr><th>Remarks</th><td>{{ $inspection->remarks ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('inspections.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
