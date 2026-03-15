<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AvailabilityStatus;
use App\Models\Countries;
use App\Models\States;
use Illuminate\Http\Request;


class AvailabilityStatusController extends Controller
{
    public function index(Request $request)
    {

        $query = AvailabilityStatus::query();
        $availability_status = $query->orderby('name', 'ASC')->get();

        return view('availability_status.index', [
            'availability_status' => $availability_status,
        ]);
    }

    public function create()
    {
        return view('availability_status.create', []);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:App\Models\AvailabilityStatus,name'
        ]);

        $availability_status = new AvailabilityStatus();
        $availability_status->name = $request->get('name');
        $availability_status->save();

        return redirect()->route('availability_status.index');
    }

    public function edit(Request $request)
    {
        $id = $request->route('id');
        $availability_status = AvailabilityStatus::findOrFail($id);
        return view('availability_status.edit', ['availability_status' => $availability_status]);
    }

    public function update(Request $request)
    {
        $id = $request->route('id');

        $request->validate([
            'name' => 'required|unique:App\Models\AvailabilityStatus,name,' . $id
        ]);

        $availability_status = AvailabilityStatus::findOrFail($id);
        $availability_status->name = $request->get('name');
        $availability_status->save();

        return redirect()->route('availability_status.index')->with('success', 'Availability Status updated successfully.');
    }

    public function destroy(Request $request)
    {
        $id = $request->route('id');
        $example = AvailabilityStatus::findOrFail($id);
        $example->delete();

        return redirect()->route('availability_status.index')->with('success', 'Availability Status deleted successfully.');
    }
}
