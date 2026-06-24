<?php
namespace App\Http\Controllers;

use App\Models\{DisposalRecord, Equipment};
use Illuminate\Http\Request;

class DisposalController extends Controller
{
    public function index()
    {
        $disposals = DisposalRecord::paginate(15);
        return view('disposals.index', compact('disposals'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('disposals.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        DisposalRecord::create($request->all());
        return redirect()->route('disposals.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $disposal = DisposalRecord::findOrFail($id);
        return view('disposals.show', compact('disposal'));
    }

    public function edit(string $id)
    {
        $disposal = DisposalRecord::findOrFail($id);
        $equipments = Equipment::all();
        return view('disposals.edit', compact('disposal', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $disposal = DisposalRecord::findOrFail($id);
        $disposal->update($request->all());
        return redirect()->route('disposals.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        DisposalRecord::findOrFail($id)->delete();
        return redirect()->route('disposals.index')->with('success', 'Deleted successfully.');
    }
}
