<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cities;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Show the profile for the given user.
     *
     * @param  int  $id
     * @return View
     */
    public function getCity(Request $request)
    {
        $cities = Cities::select(['id', 'name'])->where('state_id', $request->input('stateId'))->orderBy('name', 'asc')->get();
        return ['city' => $cities->toArray()];
    }
}
