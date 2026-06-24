@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Equipment</h5>
                <h2 class="mb-0">{{ $totalEquipment ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Available</h5>
                <h2 class="mb-0">{{ $availableEquipment ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Assigned</h5>
                <h2 class="mb-0">{{ $assignedEquipment ?? 0 }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <h5 class="card-title">Under Maintenance</h5>
                <h2 class="mb-0">{{ $maintenanceEquipment ?? 0 }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Recent Assignments</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead><tr><th>Equipment</th><th>Assigned To</th><th>Date</th></tr></thead>
                    <tbody>
                        @forelse($recentAssignments ?? [] as $assignment)
                        <tr>
                            <td>{{ $assignment->equipment->name ?? 'N/A' }}</td>
                            <td>{{ $assignment->assigned_to }}</td>
                            <td>{{ $assignment->assigned_date }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center">No assignments</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Pending Maintenance</div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead><tr><th>Equipment</th><th>Title</th><th>Scheduled Date</th></tr></thead>
                    <tbody>
                        @forelse($pendingMaintenance ?? [] as $schedule)
                        <tr>
                            <td>{{ $schedule->equipment->name ?? 'N/A' }}</td>
                            <td>{{ $schedule->title }}</td>
                            <td>{{ $schedule->scheduled_date }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center">No pending maintenance</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
