@extends('layouts.app')
@section('title', 'Supplier Detail')
@section('page-title', 'Supplier Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Master Data', 'route' => 'suppliers.index'], ['label' => 'Suppliers', 'route' => 'suppliers.index'], ['label' => 'Detail']]
    ])
@endsection
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card">
        <div class="card-header"><span><i class="fas fa-info-circle me-2 text-primary"></i>Supplier Information</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <tr><th style="width:140px">Supplier Name</th><td>{{ $supplier->supplier_name }}</td></tr>
                <tr><th>Contact Person</th><td>{{ $supplier->contact_person ?? 'N/A' }}</td></tr>
                <tr><th>Contact No</th><td>{{ $supplier->contact_no ?? 'N/A' }}</td></tr>
                <tr><th>Email</th><td>{{ $supplier->email ?? 'N/A' }}</td></tr>
                <tr><th>Address</th><td>{{ $supplier->address ?? 'N/A' }}</td></tr>
            </table>
            <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back</a>
        </div>
    </div>
</div></div>
@endsection
