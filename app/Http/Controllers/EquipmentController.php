<?php
namespace App\Http\Controllers;

use App\Models\{Equipment, EquipmentCategory, Supplier, Office};
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $equipments = $query->paginate(15);
        $categories = EquipmentCategory::all();

        return view('equipments.index', compact('equipments', 'categories'));
    }

    public function create()
    {
        $categories = EquipmentCategory::all();
        $suppliers = Supplier::all();
        $offices = Office::all();
        return view('equipments.create', compact('categories', 'suppliers', 'offices'));
    }

    public function store(Request $request)
    {
        Equipment::create($request->all());
        return redirect()->route('equipments.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $equipment = Equipment::findOrFail($id);
        return view('equipments.show', compact('equipment'));
    }

    public function edit(string $id)
    {
        $equipment = Equipment::findOrFail($id);
        $categories = EquipmentCategory::all();
        $suppliers = Supplier::all();
        $offices = Office::all();
        return view('equipments.edit', compact('equipment', 'categories', 'suppliers', 'offices'));
    }

    public function update(Request $request, string $id)
    {
        $equipment = Equipment::findOrFail($id);
        $equipment->update($request->all());
        return redirect()->route('equipments.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        Equipment::findOrFail($id)->delete();
        return redirect()->route('equipments.index')->with('success', 'Deleted successfully.');
    }
}
