@extends('layouts.app')
@section('title', 'Disposals')
@section('page-title', 'Disposals')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions'], ['label' => 'Disposals']],
        'actions' => '<a href="'.route('disposals.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Disposal</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-recycle me-2 text-primary"></i>Disposal List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Disposal Date</th><th>Method</th><th>Remarks</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($disposals as $disposal)
                    <tr>
                        <td class="fw-medium">{{ $disposal->equipment->equipment_name ?? 'N/A' }}</td>
                        <td>{{ $disposal->disposal_date }}</td>
                        <td><span class="badge bg-info">{{ ucfirst($disposal->disposal_method) }}</span></td>
                        <td class="text-muted">{{ Str::limit($disposal->remarks, 25) ?? 'N/A' }}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('disposals.show', $disposal->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('disposals.edit', $disposal->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('disposals.destroy', $disposal->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-recycle fa-2x d-block mb-2" style="opacity:.3"></i>No disposals.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($disposals->hasPages())<div class="card-footer">{{ $disposals->links() }}</div>@endif
</div>
@endsection
