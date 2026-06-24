<?php
namespace App\Http\Controllers;

use App\Models\{RepairRecord, Equipment};
use Illuminate\Http\Request;

class RepairController extends Controller
{
    public function index()
    {
        $repairs = RepairRecord::paginate(15);
        return view('repairs.index', compact('repairs'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('repairs.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        RepairRecord::create($request->all());
        return redirect()->route('repairs.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $repair = RepairRecord::findOrFail($id);
        return view('repairs.show', compact('repair'));
    }

    public function edit(string $id)
    {
        $repair = RepairRecord::findOrFail($id);
        $equipments = Equipment::all();
        return view('repairs.edit', compact('repair', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $repair = RepairRecord::findOrFail($id);
        $repair->update($request->all());
        return redirect()->route('repairs.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        RepairRecord::findOrFail($id)->delete();
        return redirect()->route('repairs.index')->with('success', 'Deleted successfully.');
    }
}
