<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index() {
        $owners = Owner::paginate(15);
        return view('owner', compact('owners'));
    }
    
    public function delete(Request $request) {
        $id = $request->id;
        $owner = Owner::find($id);
        if($owner){
            $owner->delete();
            return redirect()->back()->with('success', 'Owner deleted successfully.');
        }
        return redirect()->back()->with('error', 'Owner not found.');
    }
}
