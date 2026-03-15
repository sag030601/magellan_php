<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TravelDocumentType;
use Illuminate\Http\Request;

class TravelDocumentTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = TravelDocumentType::query();
        $travel_document_type = $query->orderby('name', 'ASC')->get();

        return view('travel_document_type.index', [
            'travel_document_type' => $travel_document_type,
        ]);
    }

    public function create()
    {
        return view('travel_document_type.create', []);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:App\Models\TravelDocumentType,name'
        ]);

        $travel_document_type = new TravelDocumentType();
        $travel_document_type->name = $request->get('name');
        $travel_document_type->save();

        return redirect()->route('travel_document_type.index');
    }

    public function edit(Request $request)
    {
        $id = $request->route('id');
        $travel_document_type = TravelDocumentType::findOrFail($id);
        return view('travel_document_type.edit', ['travel_document_type' => $travel_document_type]);
    }

    public function update(Request $request)
    {
        $id = $request->route('id');

        $request->validate([
            'name' => 'required|unique:App\Models\TravelDocumentType,name,' . $id
        ]);

        $travel_document_type = TravelDocumentType::findOrFail($id);
        $travel_document_type->name = $request->get('name');
        $travel_document_type->save();

        return redirect()->route('travel_document_type.index')->with('success', 'Travel Document Type updated successfully.');
    }

    public function destroy(Request $request)
    {
        $id = $request->route('id');
        $example = TravelDocumentType::findOrFail($id);
        $example->delete();

        return redirect()->route('travel_document_type.index')->with('success', 'Travel Document Type deleted successfully.');
    }
}
