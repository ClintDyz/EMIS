<?php
namespace App\Http\Controllers;

use App\Models\{EquipmentAssignment, Equipment};
use Illuminate\Http\Request;

class EquipmentAssignmentController extends Controller
{
    public function index()
    {
        $assignments = EquipmentAssignment::paginate(15);
        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('assignments.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        EquipmentAssignment::create($request->all());
        return redirect()->route('assignments.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $assignment = EquipmentAssignment::findOrFail($id);
        return view('assignments.show', compact('assignment'));
    }

    public function edit(string $id)
    {
        $assignment = EquipmentAssignment::findOrFail($id);
        $equipments = Equipment::all();
        return view('assignments.edit', compact('assignment', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $assignment = EquipmentAssignment::findOrFail($id);
        $assignment->update($request->all());
        return redirect()->route('assignments.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        EquipmentAssignment::findOrFail($id)->delete();
        return redirect()->route('assignments.index')->with('success', 'Deleted successfully.');
    }
}
