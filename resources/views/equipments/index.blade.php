@extends('layouts.app')
@section('title', 'Equipment')
@section('page-title', 'Equipment')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Equipment'], ['label' => 'All Equipment']],
        'actions' => '<a href="'.route('equipments.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Equipment</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header">
        <span><i class="fas fa-laptop me-2 text-primary"></i>Equipment List</span>
        <div class="d-flex gap-2">
            <select id="statusFilter" class="form-select form-select-sm" style="width:auto">
                <option value="">All Status</option>
                <option value="available">Available</option>
                <option value="in_use">In Use</option>
                <option value="under_repair">Under Repair</option>
                <option value="for_disposal">For Disposal</option>
                <option value="disposed">Disposed</option>
            </select>
            <select id="categoryFilter" class="form-select form-select-sm" style="width:auto">
                <option value="">All Categories</option>
                @foreach($categories ?? [] as $cat)
                <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table data-table" id="equipmentsTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Property No</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th class="text-end" style="width:120px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipments as $equipment)
                    <tr>
                        <td class="fw-medium">
                            <a href="{{ route('equipments.show', $equipment->id) }}" class="text-decoration-none">{{ $equipment->equipment_name }}</a>
                        </td>
                        <td><span class="badge bg-light text-dark font-monospace">{{ $equipment->property_no ?? 'N/A' }}</span></td>
                        <td>{{ $equipment->category->category_name ?? 'N/A' }}</td>
                        <td>
                            @php $statusColors = ['available'=>'success', 'in_use'=>'info', 'under_repair'=>'warning', 'for_disposal'=>'danger', 'disposed'=>'secondary']; @endphp
                            <span class="badge bg-{{ $statusColors[$equipment->status] ?? 'secondary' }}">
                                {{ ucfirst(str_replace('_', ' ', $equipment->status)) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('equipments.show', $equipment->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('equipments.edit', $equipment->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('equipments.destroy', $equipment->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">
                        <i class="fas fa-laptop fa-2x d-block mb-2" style="opacity:.3"></i>
                        No equipment found. <a href="{{ route('equipments.create') }}" class="text-decoration-none">Add one now</a>.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($equipments->hasPages())
    <div class="card-footer">
        {{ $equipments->links() }}
    </div>
    @endif
</div>
@endsection
