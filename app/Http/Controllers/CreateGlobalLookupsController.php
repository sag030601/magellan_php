<?php

namespace App\Http\Controllers;

use App\Models\GlobalLookup;
use Illuminate\Http\Request;

class CreateGlobalLookupsController extends Controller
{
    
    public $types = ['Sign Off Reason', 'Sign On Document', 'Document Verification', 'Course Category'];
    
    public function index(){
        return view('global_lookups.create_global_lookups',[
            'lookup' => new GlobalLookup(),
            'types' => $this->types,
        ]);
    }
    
    
    public function edit($id)
    {
        $lookup = GlobalLookup::findOrFail($id);
        return view('global_lookups.create_global_lookups', [
            'lookup' => $lookup,
            'types' => $this->types,
        ]);
    }

    public function save(Request $request, $id = null)
    {
        $validated = $request->validate([
            'type'   => 'required|string|max:255',
            'option' => 'required|string|max:255',
        ]);

        if ($id) {
            $lookup = GlobalLookup::findOrFail($id);
            $lookup->update($validated);
        } else {
            GlobalLookup::create($validated);
        }

        return redirect()
            ->route('global_lookups.index')
            ->with('success', 'Data saved successfully.');
    }

}
