@extends('layouts.app')
@section('title', 'Maintenance Records')
@section('page-title', 'Maintenance Records')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance'], ['label' => 'Records']],
        'actions' => '<a href="'.route('maintenance-records.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Record</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-clipboard-list me-2 text-primary"></i>Maintenance Record List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Date</th><th>Type</th><th>Technician</th><th>Cost</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($records as $record)
                    <tr>
                        <td class="fw-medium">{{ $record->equipment->equipment_name ?? 'N/A' }}</td>
                        <td>{{ $record->maintenance_date }}</td>
                        <td><span class="badge bg-{{ $record->maintenance_type == 'preventive' ? 'primary' : ($record->maintenance_type == 'corrective' ? 'warning' : 'info') }}">{{ ucfirst($record->maintenance_type) }}</span></td>
                        <td>{{ $record->technician }}</td>
                        <td>@if($record->cost)₱{{ number_format($record->cost, 2) }}@else<span class="text-muted">N/A</span>@endif</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('maintenance-records.show', $record->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('maintenance-records.edit', $record->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('maintenance-records.destroy', $record->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4 text-muted"><i class="fas fa-clipboard-list fa-2x d-block mb-2" style="opacity:.3"></i>No records.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($records->hasPages())<div class="card-footer">{{ $records->links() }}</div>@endif
</div>
@endsection
