<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PreMedicalDocumentType;
use App\Models\Countries;
use App\Models\States;
use Illuminate\Http\Request;

class PreMedicalDocumentTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = PreMedicalDocumentType::query();
        $pre_medical_document_type = $query->orderby('name', 'ASC')->get();

        return view('pre_medical_document_type.index', [
            'pre_medical_document_type' => $pre_medical_document_type,
        ]);
    }

    public function create()
    {
        return view('pre_medical_document_type.create', []);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:App\Models\PreMedicalDocumentType,name'
        ]);

        $pre_medical_document_type = new PreMedicalDocumentType();
        $pre_medical_document_type->name = $request->get('name');
        $pre_medical_document_type->save();

        return redirect()->route('pre_medical_document_type.index');
    }

    public function edit(Request $request)
    {
        $id = $request->route('id');
        $pre_medical_document_type = PreMedicalDocumentType::findOrFail($id);
        return view('pre_medical_document_type.edit', ['pre_medical_document_type' => $pre_medical_document_type]);
    }

    public function update(Request $request)
    {
        $id = $request->route('id');

        $request->validate([
            'name' => 'required|unique:App\Models\PreMedicalDocumentType,name,' . $id
        ]);

        $pre_medical_document_type = PreMedicalDocumentType::findOrFail($id);
        $pre_medical_document_type->name = $request->get('name');
        $pre_medical_document_type->save();

        return redirect()->route('pre_medical_document_type.index')->with('success', 'Pre-Medical Document Type updated successfully.');
    }

    public function destroy(Request $request)
    {
        $id = $request->route('id');
        $example = PreMedicalDocumentType::findOrFail($id);
        $example->delete();

        return redirect()->route('pre_medical_document_type.index')->with('success', 'Pre-Medical Document Type deleted successfully.');
    }
}
