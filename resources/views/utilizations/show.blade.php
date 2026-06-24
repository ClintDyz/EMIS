@extends('layouts.app')
@section('title', 'Utilization Detail')
@section('page-title', 'Utilization Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Records', 'route' => 'utilizations.index'], ['label' => 'Utilizations', 'route' => 'utilizations.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Utilization Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:140px">Equipment</th><td>{{ $utilization->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>Date</th><td>{{ $utilization->date }}</td></tr>
                <tr><th>Hours Used</th><td>{{ $utilization->hours_used }}</td></tr>
                <tr><th>Purpose</th><td>{{ $utilization->purpose ?? 'N/A' }}</td></tr>
                <tr><th>Remarks</th><td>{{ $utilization->remarks ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('utilizations.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
