<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class CreateOwnerController extends Controller
{
    public function index()
    {
        return view('owner_add');
    }
    
    public function edit($id)
    {
        $owner = Owner::findOrFail($id);
        return view('owner_add', compact('owner'));
    }
    
    public function save(Request $request, $id = null)
    {
        $validated = $request->validate([
            'registered_ship_owner'     => 'required|string|max:255',
            'ship_owner_representative' => 'required|string|max:255',
            'principle_name'            => 'required|string|max:255',
            'email'                     => 'required|email|max:255',
            'registered_ship_owner_address' => 'required|string|max:255',
            'ship_owner_representative_address' => 'required|string|max:255',
            'principle_address'         => 'required|string|max:255',
            'contact_number'            => 'required|numeric',
            'validity_type'             => 'nullable|string|max:255',
            'validity_date'             => 'required|date',
            'agreement_type'            => 'nullable|string|max:255',
            'agreement'               => 'nullable|file|mimes:pdf|max:5120',
            'manager_chain_agreement' => 'nullable|file|mimes:pdf|max:5120',
            'other_document'          => 'nullable|file|mimes:pdf|max:5120',

        ]);

        $owner = $id ? Owner::findOrFail($id) : new Owner();

        $owner->fill($validated);

        if ($request->hasFile('agreement')) {
            $owner->agreement = $request->file('agreement')->store('agreements', 'public');
        }

        if ($request->hasFile('manager_chain_agreement')) {
            $owner->manager_chain_agreement = $request->file('manager_chain_agreement')->store('manager_chains', 'public');
        }

        if ($request->hasFile('other_document')) {
            $owner->other_document = $request->file('other_document')->store('other_documents', 'public');
        }

        $owner->save();

        return redirect()->route('owner')->with('success', $id ? 'Owner updated successfully.' : 'Owner created successfully.');
    }
}
