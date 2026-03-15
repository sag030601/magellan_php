<?php

namespace App\Http\Controllers;

use App\Models\GlobalLookup;
use Illuminate\Http\Request;

class GlobalLookupController extends Controller
{
    public function index()
    {
        $lookups = GlobalLookup::get();
        return view('global_lookups.global_lookups', [
            'lookups' => $lookups
        ]);
    }
}
