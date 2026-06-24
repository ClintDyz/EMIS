@extends('layouts.app')
@section('title', 'Calibration Detail')
@section('page-title', 'Calibration Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Quality', 'route' => 'calibrations.index'], ['label' => 'Calibrations', 'route' => 'calibrations.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Calibration Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:160px">Equipment</th><td>{{ $calibration->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>Calibration Date</th><td>{{ $calibration->calibration_date }}</td></tr>
                <tr><th>Next Calibration</th><td>{{ $calibration->next_calibration_date ?? 'N/A' }}</td></tr>
                <tr><th>Calibrated By</th><td>{{ $calibration->calibrated_by ?? 'N/A' }}</td></tr>
                <tr><th>Result</th><td>{!! $calibration->result == 'pass' ? '<span class="badge bg-success">Pass</span>' : '<span class="badge bg-danger">Fail</span>' !!}</td></tr>
            </table>
            <a href="{{ route('calibrations.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
