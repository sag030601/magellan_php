<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Countries;
use App\Models\States;
use Illuminate\Http\Request;


class StateController extends Controller
{
    public function index(Request $request)
    {
        $country_id = $request->get('country_id');
        $query = States::query();
        if ($country_id) {
            $query->where('country_id', $country_id);
        }
        $states = $query->orderby('name', 'ASC')->paginate(100)->withQueryString();
        $countries = Countries::orderby('name', 'ASC')->get();
        return view('state.index', [
            'states' => $states,
            'countries' => $countries
        ]);
    }

    public function create()
    {
        $countries = Countries::orderby('name', 'ASC')->get();
        return view('state.create', [
            'countries' => $countries
        ]);
    }

    public function store(Request $request)
    {
        $country_id = $request->get('country_id');
        $request->validate([
            'country_id' => 'required',
            'name' => 'required|unique:App\Models\States,name,NULL,id,country_id,' . $country_id
        ], [
            'name.unique' => '":input" state is already added for this state.',
        ]);

        $state = new States();
        $state->name = $request->get('name');
        $state->country_id = $country_id;
        $state->save();

        return redirect()->route('state.index', ['country_id' => $country_id])->with('success', 'State added successfully.');
    }

    public function edit($id)
    {
        $state = States::findOrFail($id);
        return view('state.edit', ['state' => $state]);
    }

    public function update(Request $request)
    {
        $state_id = $request->route('id');
        $request->validate([
            'name' => 'required|unique:App\Models\States,name,' . $state_id . ',id',
        ]);
        $state = States::findOrFail($state_id);
        $state->name = $request->get('name');
        $state->save();

        return redirect()->route('state.index')->with('success', 'State updated successfully.');
    }

    public function destroy($id)
    {
        $example = States::findOrFail($id);
        $example->delete();
        return redirect()->route('state.index');
    }
}
