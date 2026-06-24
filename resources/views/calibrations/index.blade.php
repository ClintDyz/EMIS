@extends('layouts.app')
@section('title', 'Calibrations')
@section('page-title', 'Calibrations')
@section('breadcrumb')
    @include('partials.breadcrumb', [
        'crumbs' => [['label' => 'Quality'], ['label' => 'Calibrations']],
        'actions' => '<a href="'.route('calibrations.create').'" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add Calibration</a>'
    ])
@endsection
@section('content')
<div class="card">
    <div class="card-header"><span><i class="fas fa-certificate me-2 text-primary"></i>Calibration List</span></div>
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table">
                <thead><tr><th>Equipment</th><th>Calibration Date</th><th>Next Calibration</th><th>Result</th><th class="text-end" style="width:120px">Actions</th></tr></thead>
                <tbody>
                    @forelse($calibrations as $calibration)
                    <tr>
                        <td class="fw-medium">{{ $calibration->equipment->equipment_name ?? 'N/A' }}</td>
                        <td>{{ $calibration->calibration_date }}</td>
                        <td>{{ $calibration->next_calibration_date ?? 'N/A' }}</td>
                        <td>{!! $calibration->result == 'pass' ? '<span class="badge bg-success">Pass</span>' : '<span class="badge bg-danger">Fail</span>' !!}</td>
                        <td class="text-end">
                            <div class="table-actions justify-content-end">
                                <a href="{{ route('calibrations.show', $calibration->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="View"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('calibrations.edit', $calibration->id) }}" class="btn btn-sm btn-soft-primary" data-bs-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('calibrations.destroy', $calibration->id) }}" method="POST" class="d-inline delete-form">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-soft-primary" style="color:#dc3545;" data-bs-toggle="tooltip" title="Delete"><i class="fas fa-trash-alt"></i></button></form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted"><i class="fas fa-certificate fa-2x d-block mb-2" style="opacity:.3"></i>No calibrations.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($calibrations->hasPages())<div class="card-footer">{{ $calibrations->links() }}</div>@endif
</div>
@endsection
