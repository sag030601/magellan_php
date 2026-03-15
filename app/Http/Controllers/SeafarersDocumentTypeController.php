<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Countries;
use App\Models\DocumentType;
use App\Models\GlobalLookup;
use App\Models\States;
use Illuminate\Http\Request;


class SeafarersDocumentTypeController extends Controller
{
    public function index(Request $request)
    {

        $query = DocumentType::query();
        $seafarers_document_type = $query->orderby('name', 'ASC')->get();

        $course_categories = GlobalLookup::where('type', 'Course Category')->get()->pluck('option','id')->toArray();
        return view('seafarers_document_type.index', [
            'seafarers_document_type' => $seafarers_document_type,
            'course_categories' => $course_categories,
        ]);
    }

    public function create()
    {
        $course_categories = GlobalLookup::where('type', 'Course Category')->get();
        return view('seafarers_document_type.create', [
            'course_categories' => $course_categories
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:App\Models\DocumentType,name',
            'course_name' => 'nullable|string|max:255'
        ]);

        $seafarers_document_type = new DocumentType();
        $seafarers_document_type->name = $request->get('name');
        $seafarers_document_type->course_name = $request->get('course_name');
        $seafarers_document_type->save();

        return redirect()->route('seafarers_document_type.index');
    }

    public function edit(Request $request)
    {
        $id = $request->route('id');
        $seafarers_document_type = DocumentType::findOrFail($id);
        $course_categories = GlobalLookup::where('type', 'Course Category')->get();
        return view('seafarers_document_type.edit', [
            'seafarers_document_type' => $seafarers_document_type,
            'course_categories' => $course_categories,
        ]);
    }

    public function update(Request $request)
    {
        $id = $request->route('id');

        $request->validate([
            'name' => 'required|unique:App\Models\DocumentType,name,' . $id,
            'course_name' => 'nullable|string|max:255'
        ]);

        $seafarers_document_type = DocumentType::findOrFail($id);
        $seafarers_document_type->name = $request->get('name');
        $seafarers_document_type->course_name = $request->get('course_name');
        $seafarers_document_type->save();

        return redirect()->route('seafarers_document_type.index')->with('success', 'Seafarers Document Type updated successfully.');
    }

    public function destroy(Request $request)
    {
        $id = $request->route('id');
        $example = DocumentType::findOrFail($id);
        $example->delete();

        return redirect()->route('seafarers_document_type.index')->with('success', 'Seafarers Document Type deleted successfully.');
    }
}
