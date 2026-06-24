@extends('layouts.app')
@section('title', 'Inspections')
@section('page-title', 'Inspections')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Quality'], ['label' => 'Inspections']],
        'actions' => '<a href="'.route('inspections.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Inspection</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-clipboard-check me-2 text-primary"></i>Inspection List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Inspection Date</th><th>Inspected By</th><th>Result</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($inspections as $inspection)
                    <tr>
                        <td class="fw-medium">{{ $inspection->equipment->equipment_name ?? 'N/A' }}</td>
                        <td>{{ $inspection->inspection_date }}</td>
                        <td>{{ $inspection->inspected_by }}</td>
                        <td>{!! $inspection->result == 'pass' ? '<span class="badge bg-success">Pass</span>' : ($inspection->result == 'conditional' ? '<span class="badge bg-warning text-dark">Conditional</span>' : '<span class="badge bg-danger">Fail</span>') !!}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('inspections.show', $inspection->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('inspections.edit', $inspection->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('inspections.destroy', $inspection->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-clipboard-check fa-2x d-block mb-2" style="opacity:.3"></i>No inspections.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($inspections->hasPages())<div class="card-footer">{{ $inspections->links() }}</div>@endif
</div>
@endsection
