@extends('layouts.app')
@section('title', 'Transfer Detail')
@section('page-title', 'Transfer Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions', 'route' => 'transfers.index'], ['label' => 'Transfers', 'route' => 'transfers.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Transfer Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:140px">Equipment</th><td>{{ $transfer->equipment->equipment_name ?? 'N/A' }}</td></tr>
                <tr><th>From Office</th><td>{{ $transfer->fromOffice->office_name ?? 'N/A' }}</td></tr>
                <tr><th>To Office</th><td>{{ $transfer->toOffice->office_name ?? 'N/A' }}</td></tr>
                <tr><th>Transfer Date</th><td>{{ $transfer->transfer_date }}</td></tr>
                <tr><th>Remarks</th><td>{{ $transfer->remarks ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('transfers.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
