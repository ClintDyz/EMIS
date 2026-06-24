@extends('layouts.app')
@section('title', 'Equipment Assignments')
@section('page-title', 'Equipment Assignments')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Transactions'], ['label' => 'Assignments']],
        'actions' => '<a href="'.route('assignments.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Assignment</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-users me-2 text-primary"></i>Assignment List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Assigned To</th><th>Date Assigned</th><th>Remarks</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($assignments as $assignment)
                    <tr>
                        <td class="fw-medium">{{ $assignment->equipment->equipment_name ?? 'N/A' }}</td>
                        <td>{{ $assignment->assigned_to }}</td>
                        <td>{{ $assignment->assigned_date }}</td>
                        <td class="text-muted">{{ Str::limit($assignment->remarks, 25) ?? 'N/A' }}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('assignments.show', $assignment->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('assignments.edit', $assignment->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('assignments.destroy', $assignment->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-users fa-2x d-block mb-2" style="opacity:.3"></i>No assignments.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($assignments->hasPages())<div class="card-footer">{{ $assignments->links() }}</div>@endif
</div>
@endsection
