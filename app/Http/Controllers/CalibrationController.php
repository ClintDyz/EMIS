<?php
namespace App\Http\Controllers;

use App\Models\{CalibrationRecord, Equipment};
use Illuminate\Http\Request;

class CalibrationController extends Controller
{
    public function index()
    {
        $calibrations = CalibrationRecord::paginate(15);
        return view('calibrations.index', compact('calibrations'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('calibrations.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        CalibrationRecord::create($request->all());
        return redirect()->route('calibrations.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $calibration = CalibrationRecord::findOrFail($id);
        return view('calibrations.show', compact('calibration'));
    }

    public function edit(string $id)
    {
        $calibration = CalibrationRecord::findOrFail($id);
        $equipments = Equipment::all();
        return view('calibrations.edit', compact('calibration', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $calibration = CalibrationRecord::findOrFail($id);
        $calibration->update($request->all());
        return redirect()->route('calibrations.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        CalibrationRecord::findOrFail($id)->delete();
        return redirect()->route('calibrations.index')->with('success', 'Deleted successfully.');
    }
}
