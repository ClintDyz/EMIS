<?php
namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Office;
use App\Models\Supplier;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEquipment = Equipment::count();
        $totalOffices = Office::count();
        $totalSuppliers = Supplier::count();

        $available = Equipment::where('status', 'available')->count();
        $underRepair = Equipment::where('status', 'under_repair')->count();
        $forMaintenance = Equipment::where('status', 'for_maintenance')->count();
        $forCalibration = Equipment::whereIn('id', function ($q) {
            $q->select('equipment_id')->from('calibration_records')
              ->where('next_due_date', '<=', now()->addDays(30));
        })->count();
        $forDisposal = Equipment::where('status', 'for_disposal')->count();

        $statusCounts = Equipment::selectRaw('status, count(*) as count')
            ->groupBy('status')->pluck('count', 'status')->toArray();

        $categories = \App\Models\EquipmentCategory::withCount('equipments')->get();
        $categoryLabels = $categories->pluck('category_name')->toArray();
        $categoryCounts = $categories->pluck('equipments_count')->toArray();

        return view('dashboard.index', compact(
            'totalEquipment', 'totalOffices', 'totalSuppliers',
            'available', 'underRepair', 'forMaintenance',
            'forCalibration', 'forDisposal',
            'statusCounts', 'categoryLabels', 'categoryCounts'
        ));
    }
}
