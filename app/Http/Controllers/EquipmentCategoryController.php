<?php
namespace App\Http\Controllers;

use App\Models\EquipmentCategory;
use Illuminate\Http\Request;

class EquipmentCategoryController extends Controller
{
    public function index()
    {
        $categories = EquipmentCategory::paginate(15);
        return view('equipment-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('equipment-categories.create');
    }

    public function store(Request $request)
    {
        EquipmentCategory::create($request->all());
        return redirect()->route('equipment-categories.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $category = EquipmentCategory::findOrFail($id);
        return view('equipment-categories.show', compact('category'));
    }

    public function edit(string $id)
    {
        $category = EquipmentCategory::findOrFail($id);
        return view('equipment-categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = EquipmentCategory::findOrFail($id);
        $category->update($request->all());
        return redirect()->route('equipment-categories.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        EquipmentCategory::findOrFail($id)->delete();
        return redirect()->route('equipment-categories.index')->with('success', 'Deleted successfully.');
    }
}
