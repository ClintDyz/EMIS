@extends('layouts.app')
@section('title', 'Equipment Detail')
@section('page-title', 'Equipment Detail')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Equipment', 'route' => 'equipments.index'], ['label' => 'All Equipment', 'route' => 'equipments.index'], ['label' => 'Detail']],
        'actions' => '<a href="'.route('equipments.edit', $equipment->id).'" class="btn btn-primary btn-sm"><i class="fas fa-edit me-1"></i>Edit</a>'
    ])
@endsection
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-info-circle me-2 text-primary"></i>Equipment Information</span>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><th style="width:160px">Equipment Name</th><td class="fw-medium">{{ $equipment->equipment_name }}</td></tr>
                    <tr><th>Property No</th><td><span class="badge bg-light text-dark font-monospace">{{ $equipment->property_no ?? 'N/A' }}</span></td></tr>
                    <tr><th>Serial No</th><td>{{ $equipment->serial_no ?? 'N/A' }}</td></tr>
                    <tr><th>Category</th><td>{{ $equipment->category->category_name ?? 'N/A' }}</td></tr>
                    <tr><th>Supplier</th><td>{{ $equipment->supplier->supplier_name ?? 'N/A' }}</td></tr>
                    <tr><th>Office</th><td>{{ $equipment->office->office_name ?? 'N/A' }}</td></tr>
                    <tr><th>Brand</th><td>{{ $equipment->brand ?? 'N/A' }}</td></tr>
                    <tr><th>Model</th><td>{{ $equipment->model ?? 'N/A' }}</td></tr>
                    <tr><th>Specifications</th><td>{{ $equipment->specifications ?? 'N/A' }}</td></tr>
                    <tr><th>Description</th><td>{{ $equipment->description ?? 'N/A' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-chart-simple me-2 text-primary"></i>Status & Financial</span>
            </div>
            <div class="card-body">
                @php $statusColors = ['available'=>'success', 'in_use'=>'info', 'under_repair'=>'warning', 'for_disposal'=>'danger', 'disposed'=>'secondary']; @endphp
                <div class="mb-3">
                    <label class="text-muted small">Status</label>
                    <div><span class="badge bg-{{ $statusColors[$equipment->status] ?? 'secondary' }} fs-6">{{ ucfirst(str_replace('_', ' ', $equipment->status)) }}</span></div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Purchase Date</label>
                    <div class="fw-medium">{{ $equipment->purchase_date ? $equipment->purchase_date->format('M d, Y') : 'N/A' }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Acquisition Cost</label>
                    <div class="fw-medium">{{ $equipment->acquisition_cost ? 'PHP ' . number_format($equipment->acquisition_cost, 2) : 'N/A' }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Warranty Expiry</label>
                    <div class="fw-medium">{{ $equipment->warranty_expiry ? $equipment->warranty_expiry->format('M d, Y') : 'N/A' }}</div>
                </div>
                <div>
                    <label class="text-muted small">Remarks</label>
                    <div>{{ $equipment->remarks ?? 'N/A' }}</div>
                </div>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ route('equipments.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to List</a>
        </div>
    </div>
</div>
@endsection
