<?php
namespace App\Http\Controllers;

use App\Models\{MaintenanceRecord, Equipment};
use Illuminate\Http\Request;

class MaintenanceRecordController extends Controller
{
    public function index()
    {
        $maintenanceRecords = MaintenanceRecord::paginate(15);
        return view('maintenance-records.index', compact('maintenanceRecords'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('maintenance-records.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        MaintenanceRecord::create($request->all());
        return redirect()->route('maintenance-records.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $maintenanceRecord = MaintenanceRecord::findOrFail($id);
        return view('maintenance-records.show', compact('maintenanceRecord'));
    }

    public function edit(string $id)
    {
        $maintenanceRecord = MaintenanceRecord::findOrFail($id);
        $equipments = Equipment::all();
        return view('maintenance-records.edit', compact('maintenanceRecord', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $maintenanceRecord = MaintenanceRecord::findOrFail($id);
        $maintenanceRecord->update($request->all());
        return redirect()->route('maintenance-records.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        MaintenanceRecord::findOrFail($id)->delete();
        return redirect()->route('maintenance-records.index')->with('success', 'Deleted successfully.');
    }
}
