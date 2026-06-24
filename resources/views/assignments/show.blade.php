@extends('layouts.app')
@section('title', 'Assignment Detail')
@section('page-title', 'Assignment Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions', 'route' => 'assignments.index'], ['label' => 'Assignments', 'route' => 'assignments.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Assignment Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:140px">Equipment</th><td>{{ $assignment->equipment->equipment_name ?? 'N/A' }} ({{ $assignment->equipment->equipment_code ?? '' }})</td></tr>
                <tr><th>Assigned To</th><td>{{ $assignment->assigned_to }}</td></tr>
                <tr><th>Date Assigned</th><td>{{ $assignment->assigned_date }}</td></tr>
                <tr><th>Remarks</th><td>{{ $assignment->remarks ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
