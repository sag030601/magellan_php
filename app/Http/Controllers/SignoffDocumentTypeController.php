<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SignoffDocumentType;
use Illuminate\Http\Request;

class SignoffDocumentTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = SignoffDocumentType::query();
        $signoff_document_type = $query->orderby('name', 'ASC')->get();

        return view('signoff_document_type.index', [
            'signoff_document_type' => $signoff_document_type,
        ]);
    }

    public function create()
    {
        return view('signoff_document_type.create', []);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:App\Models\SignoffDocumentType,name'
        ]);

        $signoff_document_type = new SignoffDocumentType();
        $signoff_document_type->name = $request->get('name');
        $signoff_document_type->save();

        return redirect()->route('signoff_document_type.index');
    }

    public function edit(Request $request)
    {
        $id = $request->route('id');
        $signoff_document_type = SignoffDocumentType::findOrFail($id);
        return view('signoff_document_type.edit', ['signoff_document_type' => $signoff_document_type]);
    }

    public function update(Request $request)
    {
        $id = $request->route('id');

        $request->validate([
            'name' => 'required|unique:App\Models\SignoffDocumentType,name,' . $id
        ]);

        $signoff_document_type = SignoffDocumentType::findOrFail($id);
        $signoff_document_type->name = $request->get('name');
        $signoff_document_type->save();

        return redirect()->route('signoff_document_type.index')->with('success', 'Signoff Document Type updated successfully.');
    }

    public function destroy(Request $request)
    {
        $id = $request->route('id');
        $example = SignoffDocumentType::findOrFail($id);
        $example->delete();

        return redirect()->route('signoff_document_type.index')->with('success', 'Signoff Document Type deleted successfully.');
    }
}
