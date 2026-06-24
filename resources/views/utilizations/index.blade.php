@extends('layouts.app')
@section('title', 'Utilizations')
@section('page-title', 'Utilizations')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Records'], ['label' => 'Utilizations']],
        'actions' => '<a href="'.route('utilizations.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Utilization</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-chart-line me-2 text-primary"></i>Utilization Log</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Date</th><th>Hours Used</th><th>Purpose</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($utilizations as $utilization)
                    <tr>
                        <td class="fw-medium">{{ $utilization->equipment->equipment_name ?? 'N/A' }}</td>
                        <td>{{ $utilization->date }}</td>
                        <td>{{ $utilization->hours_used }}</td>
                        <td class="text-muted">{{ Str::limit($utilization->purpose, 30) }}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('utilizations.show', $utilization->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('utilizations.edit', $utilization->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('utilizations.destroy', $utilization->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-chart-line fa-2x d-block mb-2" style="opacity:.3"></i>No utilizations.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($utilizations->hasPages())<div class="card-footer">{{ $utilizations->links() }}</div>@endif
</div>
@endsection
