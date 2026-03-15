<?php

namespace App\Http\Controllers;

use App\Models\Vessel;
use Illuminate\Http\Request;

class VesselController extends Controller
{
    public function index() {
        $vessels = Vessel::paginate(15);
        return view('vessel', compact('vessels'));
    }
    
    public function delete(Request $request) {
        $id = $request->id;
        $vessel = Vessel::find($id);
        if($vessel){
            $vessel->delete();
            return redirect()->back()->with('success', 'Vessel deleted successfully.');
        }
        return redirect()->back()->with('error', 'Vessel not found.');
    }
}
