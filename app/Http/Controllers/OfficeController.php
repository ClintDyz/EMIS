<?php
namespace App\Http\Controllers;

use App\Models\Office;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function index()
    {
        $offices = Office::paginate(15);
        return view('offices.index', compact('offices'));
    }

    public function create()
    {
        return view('offices.create');
    }

    public function store(Request $request)
    {
        Office::create($request->all());
        return redirect()->route('offices.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $office = Office::findOrFail($id);
        return view('offices.show', compact('office'));
    }

    public function edit(string $id)
    {
        $office = Office::findOrFail($id);
        return view('offices.edit', compact('office'));
    }

    public function update(Request $request, string $id)
    {
        $office = Office::findOrFail($id);
        $office->update($request->all());
        return redirect()->route('offices.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        Office::findOrFail($id)->delete();
        return redirect()->route('offices.index')->with('success', 'Deleted successfully.');
    }
}
