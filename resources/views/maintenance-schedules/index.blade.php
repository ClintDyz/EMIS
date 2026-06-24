@extends('layouts.app')
@section('title', 'Maintenance Schedules')
@section('page-title', 'Maintenance Schedules')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance'], ['label' => 'Schedules']],
        'actions' => '<a href="'.route('maintenance-schedules.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Schedule</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-calendar-alt me-2 text-primary"></i>Schedule List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Type</th><th>Scheduled Date</th><th>Technician</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($schedules as $schedule)
                    <tr>
                        <td class="fw-medium">{{ $schedule->equipment->equipment_name ?? 'N/A' }}</td>
                        <td><span class="badge bg-{{ $schedule->maintenance_type == 'preventive' ? 'primary' : ($schedule->maintenance_type == 'corrective' ? 'warning' : 'info') }}">{{ ucfirst($schedule->maintenance_type) }}</span></td>
                        <td>{{ $schedule->scheduled_date }}</td>
                        <td>{{ $schedule->assigned_technician ?? 'N/A' }}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('maintenance-schedules.show', $schedule->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('maintenance-schedules.edit', $schedule->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('maintenance-schedules.destroy', $schedule->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-calendar-alt fa-2x d-block mb-2" style="opacity:.3"></i>No schedules.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($schedules->hasPages())<div class="card-footer">{{ $schedules->links() }}</div>@endif
</div>
@endsection
