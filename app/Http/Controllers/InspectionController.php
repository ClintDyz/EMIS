<?php
namespace App\Http\Controllers;

use App\Models\{InspectionRecord, Equipment};
use Illuminate\Http\Request;

class InspectionController extends Controller
{
    public function index()
    {
        $inspections = InspectionRecord::paginate(15);
        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('inspections.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        InspectionRecord::create($request->all());
        return redirect()->route('inspections.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $inspection = InspectionRecord::findOrFail($id);
        return view('inspections.show', compact('inspection'));
    }

    public function edit(string $id)
    {
        $inspection = InspectionRecord::findOrFail($id);
        $equipments = Equipment::all();
        return view('inspections.edit', compact('inspection', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $inspection = InspectionRecord::findOrFail($id);
        $inspection->update($request->all());
        return redirect()->route('inspections.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        InspectionRecord::findOrFail($id)->delete();
        return redirect()->route('inspections.index')->with('success', 'Deleted successfully.');
    }
}
