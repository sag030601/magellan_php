<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Show the profile for the given user.
     *
     * @param  int  $id
     * @return View
     */
    public function listUsers(Request $request)
    {
        if (Auth::user()->role == 'admin') {
            $users = User::get();
            return view('user.index', ['users' => $users]);
        }
        return response()->json(['error' => 'Not authorized.'], 403);
    }
    public function create(Request $request)
    {
        if (Auth::user()->role == 'admin') {
            $user = User::where('id', $request->id)->first();
            return view('user.create', ['user' => $user]);
        }
        return response()->json(['error' => 'Not authorized.'], 403);
    }
    public function store(Request $request)
    {
        $request->validate([
            'fname' => 'required',
            'lname' => 'required',
            'email' => 'required|email|unique:\App\Models\User,email',
            'role' => 'required|in:admin,user',
            'password' => 'required|min:8',
            'confirm_password' => 'required|same:password',
        ]);
        $user = new User();
        $user->fname = $request->get('fname');
        $user->lname = $request->get('lname');
        $user->role = $request->get('role');
        $user->email = $request->get('email');
        $user->password = Hash::make($request->get('password'));
        $user->save();

        return redirect()->route('user.index')->with('success', 'User Added Successfully');
    }
    public function edit(Request $request)
    {
        $user = User::where('id', $request->route('id'))->first();
        return view('user.edit', ['user' => $user]);
    }
    public function update(Request $request)
    {
        if (Auth::user()->role == 'admin') {
            $user_id = $request->id;
            $fname = $request->get('fname', NULL);
            $lname = $request->get('lname', NULL);
            $role = $request->get('role', NULL);
            $password = $request->get('password', NULL);

            $request->validate([
                'fname' => 'required',
                'lname' => 'required',
                'role' => 'required|in:admin,user',
                'password' => 'nullable|min:8',
                'confirm_password' => 'nullable|same:password',
            ]);
            $user = User::find($user_id);
            $user->fname = $fname;
            $user->lname = $lname;
            $user->role = $role;
            if ($password) {
                $user->password = Hash::make($password);
            }
            $user->save();
            return redirect()->back()->with('success', 'User Updated Successfully');
        }
        return response()->json(['error' => 'Not authorized.'], 403);
    }
    public function destroy(Request $request)
    {
        $user_id = $request->route('id');
        User::where('id', $user_id)->delete();
        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }

    public function updatePassword(Request $request)
    {
        // 1️⃣ Validate request
        // $request->validate([
        //     'email' => 'required|email|exists:users,email',
        //     'new_password' => 'required|min:8|confirmed',
        // ]);

        $email = $request->email;



        // 3️⃣ Find user by email
        $user = User::where('email', $email)->first();

        // 4️⃣ Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        // 5️⃣ Cleanup OTP flag

        return response()->json([
            'message' => 'Password updated successfully'
        ]);
    }
}
