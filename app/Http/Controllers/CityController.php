<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use App\Models\Countries;
use App\Models\States;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $country_id = $request->get('country_id');
        $state_id = $request->get('state_id');

        $states = [];
        if ($country_id) {
            $states = States::where('country_id', $country_id)->get(['id', 'name']);
        }
        $cities = null;
        if ($state_id) {
            $query = Cities::query();
            $query->where('state_id', $state_id);
            $cities = $query->orderby('name', 'ASC')->paginate(100)->withQueryString();
        }
        $countries = Countries::orderby('name', 'ASC')->get();
        return view('city.index', [
            'states' => $states,
            'cities' => $cities,
            'countries' => $countries
        ]);
    }

    public function create(Request $request)
    {
        $countries = Countries::orderby('name', 'ASC')->get();
        $states = States::where('country_id', $request->get('country_id'))->orderby('name', 'ASC')->get();
        return view('city.create', [
            'countries' => $countries,
            'states' => $states
        ]);
    }

    public function store(Request $request)
    {
        $country_id = $request->get('country_id');
        $state_id = $request->get('state_id');
        $request->validate([
            'country_id' => 'required',
            'state_id' => 'required|exists:App\Models\States,id',
            'name' => 'required|unique:App\Models\Cities,name,NULL,id,state_id,' . $state_id
        ], [
            'name.required' => 'City name is required.',
            'name.unique' => '":input" city name is already added for this state.',
        ]);

        $city = new Cities();
        $city->name = $request->get('name');
        $city->state_id = $state_id;
        $city->save();

        return redirect()->route('city.index', ['country_id' => $country_id, 'state_id' => $state_id])->with('success', 'City added successfully.');
    }

    public function edit($id)
    {
        $city = Cities::findOrFail($id);
        return view('city.edit', ['city' => $city]);
    }

    public function update(Request $request)
    {
        $city_id = $request->route('id');
        $request->validate([
            'name' => 'required|unique:App\Models\Cities,name,' . $city_id . ',id',
        ]);
        $city = Cities::findOrFail($city_id);
        $city->name = $request->get('name');
        $city->save();

        return redirect()->back()->with('success', 'City updated successfully.');
    }

    public function destroy($id)
    {
        $city = Cities::findOrFail($id);
        $city->delete();
        return redirect()->back()->with('success', 'City deleted successfully.');;
    }
}
