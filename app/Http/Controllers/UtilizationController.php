<?php
namespace App\Http\Controllers;

use App\Models\{EquipmentUtilizationLog, Equipment};
use Illuminate\Http\Request;

class UtilizationController extends Controller
{
    public function index()
    {
        $utilizations = EquipmentUtilizationLog::paginate(15);
        return view('utilizations.index', compact('utilizations'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('utilizations.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        EquipmentUtilizationLog::create($request->all());
        return redirect()->route('utilizations.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $utilization = EquipmentUtilizationLog::findOrFail($id);
        return view('utilizations.show', compact('utilization'));
    }

    public function edit(string $id)
    {
        $utilization = EquipmentUtilizationLog::findOrFail($id);
        $equipments = Equipment::all();
        return view('utilizations.edit', compact('utilization', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $utilization = EquipmentUtilizationLog::findOrFail($id);
        $utilization->update($request->all());
        return redirect()->route('utilizations.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        EquipmentUtilizationLog::findOrFail($id)->delete();
        return redirect()->route('utilizations.index')->with('success', 'Deleted successfully.');
    }
}
