<?php
namespace App\Http\Controllers;

use App\Models\{MaintenanceSchedule, Equipment};
use Illuminate\Http\Request;

class MaintenanceScheduleController extends Controller
{
    public function index()
    {
        $maintenanceSchedules = MaintenanceSchedule::paginate(15);
        return view('maintenance-schedules.index', compact('maintenanceSchedules'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('maintenance-schedules.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        MaintenanceSchedule::create($request->all());
        return redirect()->route('maintenance-schedules.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $maintenanceSchedule = MaintenanceSchedule::findOrFail($id);
        return view('maintenance-schedules.show', compact('maintenanceSchedule'));
    }

    public function edit(string $id)
    {
        $maintenanceSchedule = MaintenanceSchedule::findOrFail($id);
        $equipments = Equipment::all();
        return view('maintenance-schedules.edit', compact('maintenanceSchedule', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $maintenanceSchedule = MaintenanceSchedule::findOrFail($id);
        $maintenanceSchedule->update($request->all());
        return redirect()->route('maintenance-schedules.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        MaintenanceSchedule::findOrFail($id)->delete();
        return redirect()->route('maintenance-schedules.index')->with('success', 'Deleted successfully.');
    }
}
