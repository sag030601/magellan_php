<?php

namespace App\Http\Controllers;

use App\Models\Countries;
use App\Models\Owner;
use App\Models\Vessel;
use App\Models\VesselType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateVesselController extends Controller
{
    public function index(){
        $employers = Owner::get()->pluck('principle_name');
        $ships = Vessel::get()->pluck('ship_name');
        $countries = Countries::orderBy('name', 'asc')->get();
        $vesselType = VesselType::orderBy('name', 'asc')->get();
        return view('vessel_add', ['employers' => $employers, 'ships' => $ships, 'countries' => $countries, 'vesselType' => $vesselType]);
    }
    
    public function edit($id)
    {
        $employers = Owner::get()->pluck('principle_name');
        $vessel = Vessel::findOrFail($id);
        $ships = Vessel::get()->pluck('ship_name');
        $countries = Countries::orderBy('name', 'asc')->get();
        $vesselType = VesselType::orderBy('name', 'asc')->get();
        return view('vessel_add', compact('vessel', 'employers', 'ships', 'vesselType', 'countries'));
    }

    public function save(Request $request, $id = null)
    {
        $validated = $request->validate([
            'employer'                             => 'nullable|string|max:255',
            'ship_name'                            => 'nullable|string|max:255',
            'imo_number'                           => 'required|string|max:255|unique:vessels,imo_number,' . $id,
            'official_number'                      => 'nullable|string|max:255',
            'call_sign'                            => 'nullable|string|max:255',
            'gross_tonnage'                        => 'nullable|numeric',
            'kilo_watt'                            => 'nullable|numeric',
            'ship_type'                            => 'nullable|string|max:255',
            'ship_flag'                            => 'nullable|string|max:255',
            'policy_number'                        => 'required|string|max:255|unique:vessels,policy_number,' . $id,
            'policy_validity'                      => 'nullable|date',
            'mlc_certificate_number'               => 'nullable|string|max:255',
            'mlc_issue_date'                       => 'nullable|date',
            'financial_security_document_number'   => 'nullable|string|max:255',
            'financial_security_document_validity' => 'nullable|date',

            // file validations
            'sea_document'                         => 'nullable|file|mimes:pdf|max:5120',
            'cba_document'                         => 'nullable|file|mimes:pdf|max:5120',
            'policy_document'                      => 'nullable|file|mimes:pdf|max:5120',
            'mlc_certificate'                      => 'nullable|file|mimes:pdf|max:5120',
            'financial_security_document'          => 'nullable|file|mimes:pdf|max:5120',
            'dmlc_part_1'                          => 'nullable|file|mimes:pdf|max:5120',
            'dmlc_part_2'                          => 'nullable|file|mimes:pdf|max:5120',

            'is_cba'                               => 'nullable|boolean',
        ]);

        $vessel = $id ? Vessel::findOrFail($id) : new Vessel();
        $vessel->fill($validated);

        // Handle checkbox (unchecked is not submitted)
        $vessel->is_cba = $request->has('is_cba') ? 1 : 0;

        // Handle file uploads
        foreach ([
            'sea_document',
            'cba_document',
            'policy_document',
            'mlc_certificate',
            'financial_security_document',
            'dmlc_part_1',
            'dmlc_part_2',
        ] as $fileField) {
            if ($request->hasFile($fileField)) {
                $vessel->$fileField = $request->file($fileField)->store('vessel_documents', 'public');
            }
        }

        $vessel->save();

        return redirect()->route('vessel')->with('success', $id ? 'Vessel updated successfully.' : 'Vessel created successfully.');
    }
}
