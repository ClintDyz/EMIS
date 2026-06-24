<?php
namespace App\Http\Controllers;

use App\Models\{EquipmentTransfer, Equipment, Office};
use Illuminate\Http\Request;

class TransferController extends Controller
{
    public function index()
    {
        $transfers = EquipmentTransfer::paginate(15);
        return view('transfers.index', compact('transfers'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        $offices = Office::all();
        return view('transfers.create', compact('equipments', 'offices'));
    }

    public function store(Request $request)
    {
        EquipmentTransfer::create($request->all());
        return redirect()->route('transfers.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $transfer = EquipmentTransfer::findOrFail($id);
        return view('transfers.show', compact('transfer'));
    }

    public function edit(string $id)
    {
        $transfer = EquipmentTransfer::findOrFail($id);
        $equipments = Equipment::all();
        $offices = Office::all();
        return view('transfers.edit', compact('transfer', 'equipments', 'offices'));
    }

    public function update(Request $request, string $id)
    {
        $transfer = EquipmentTransfer::findOrFail($id);
        $transfer->update($request->all());
        return redirect()->route('transfers.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        EquipmentTransfer::findOrFail($id)->delete();
        return redirect()->route('transfers.index')->with('success', 'Deleted successfully.');
    }
}
