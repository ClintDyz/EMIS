@extends('layouts.app')
@section('title', 'Disposal Detail')
@section('page-title', 'Disposal Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions', 'route' => 'disposals.index'], ['label' => 'Disposals', 'route' => 'disposals.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Disposal Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:140px">Equipment</th><td>{{ $disposal->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>Disposal Date</th><td>{{ $disposal->disposal_date }}</td></tr>
                <tr><th>Method</th><td><span class="badge bg-info">{{ ucfirst($disposal->disposal_method) }}</span></td></tr>
                <tr><th>Remarks</th><td>{{ $disposal->remarks ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('disposals.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
