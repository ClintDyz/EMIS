<?php
namespace App\Http\Controllers;

use App\Models\EquipmentDocument;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = EquipmentDocument::paginate(15);
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        return view('documents.create', compact('equipments'));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('documents', 'public');
            $data['file_path'] = $path;
        }

        EquipmentDocument::create($data);
        return redirect()->route('documents.index')->with('success', 'Created successfully.');
    }

    public function show(string $id)
    {
        $document = EquipmentDocument::findOrFail($id);
        return view('documents.show', compact('document'));
    }

    public function edit(string $id)
    {
        $document = EquipmentDocument::findOrFail($id);
        $equipments = Equipment::all();
        return view('documents.edit', compact('document', 'equipments'));
    }

    public function update(Request $request, string $id)
    {
        $document = EquipmentDocument::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('file')) {
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            $path = $request->file('file')->store('documents', 'public');
            $data['file_path'] = $path;
        }

        $document->update($data);
        return redirect()->route('documents.index')->with('success', 'Updated successfully.');
    }

    public function destroy(string $id)
    {
        $document = EquipmentDocument::findOrFail($id);

        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();
        return redirect()->route('documents.index')->with('success', 'Deleted successfully.');
    }
}
