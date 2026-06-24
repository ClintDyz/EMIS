@extends('layouts.app')
@section('title', 'Repairs')
@section('page-title', 'Repairs')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Maintenance'], ['label' => 'Repairs']],
        'actions' => '<a href="'.route('repairs.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Repair</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-tools me-2 text-primary"></i>Repair List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Repair Date</th><th>Cost</th><th>Status</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($repairs as $repair)
                    <tr>
                        <td class="fw-medium">{{ $repair->equipment->equipment_name ?? 'N/A' }}</td>
                        <td>{{ $repair->repair_date }}</td>
                        <td>@if($repair->cost)₱{{ number_format($repair->cost, 2) }}@else<span class="text-muted">N/A</span>@endif</td>
                        <td>{!! $repair->status == 'completed' ? '<span class="badge bg-success">Completed</span>' : ($repair->status == 'in-progress' ? '<span class="badge bg-warning text-dark">In Progress</span>' : '<span class="badge bg-secondary">Pending</span>') !!}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('repairs.show', $repair->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('repairs.edit', $repair->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('repairs.destroy', $repair->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-tools fa-2x d-block mb-2" style="opacity:.3"></i>No repairs.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($repairs->hasPages())<div class="card-footer">{{ $repairs->links() }}</div>@endif
</div>
@endsection
