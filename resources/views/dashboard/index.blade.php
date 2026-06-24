@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb')
    @include('partials.breadcrumb', ['crumbs' => [['label' => 'Dashboard']]])
@endsection
@section('content')
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <x-stat-card color="primary" value="{{ $totalEquipment }}" label="Total Equipment" icon="laptop" />
    </div>
    <div class="col-xl-3 col-md-6">
        <x-stat-card color="success" value="{{ $available }}" label="Available" icon="check-circle" />
    </div>
    <div class="col-xl-3 col-md-6">
        <x-stat-card color="warning" value="{{ $underRepair }}" label="Under Repair" icon="wrench" />
    </div>
    <div class="col-xl-3 col-md-6">
        <x-stat-card color="info" value="{{ $forCalibration }}" label="For Calibration" icon="balance-scale" />
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <x-stat-card color="danger" value="{{ $forDisposal }}" label="For Disposal" icon="trash-alt" />
    </div>
    <div class="col-xl-3 col-md-6">
        <x-stat-card color="secondary" value="{{ $totalOffices }}" label="Total Offices" icon="building" />
    </div>
    <div class="col-xl-3 col-md-6">
        <x-stat-card color="dark" value="{{ $totalSuppliers }}" label="Total Suppliers" icon="truck" />
    </div>
    <div class="col-xl-3 col-md-6">
        <x-stat-card color="primary" value="{{ $forMaintenance }}" label="For Maintenance" icon="tools" style="background:#6f42c1;" />
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-chart-bar me-2 text-primary"></i>Equipment by Category</span>
            </div>
            <div class="card-body">
                <canvas id="categoryChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-chart-pie me-2 text-primary"></i>Equipment Status</span>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="280"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const colorPalette = ['#0d6efd','#198754','#ffc107','#dc3545','#6c757d','#0dcaf0','#6f42c1','#fd7e14','#20c997','#d63384'];
new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($categoryLabels ?? []) !!},
        datasets: [{
            label: 'Count',
            data: {!! json_encode($categoryCounts ?? []) !!},
            backgroundColor: colorPalette.slice(0, Math.max(Object.keys($categoryCounts ?? []).length, 1)),
            borderRadius: 6,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.05)' } },
            x: { grid: { display: false } }
        }
    }
});
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_keys($statusCounts ?? [])) !!},
        datasets: [{
            data: {!! json_encode(array_values($statusCounts ?? [])) !!},
            backgroundColor: colorPalette,
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { padding: 16, usePointStyle: true } }
        },
        cutout: '65%'
    }
});
</script>
@endpush
