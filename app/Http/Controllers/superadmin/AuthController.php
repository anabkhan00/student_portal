<?php

namespace App\Http\Controllers\superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Superadmin;

class AuthController extends Controller
{
    public function showLogin()
    {
 
        return view('superadmin.autth.login');
    }

    public function login(Request $request)
    {

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $superadmin = Superadmin::where('email', $request->email)->first();

        if ($superadmin && Hash::check($request->password, $superadmin->password)) {
            session(['superadmin_logged_in' => true, 'superadmin_id' => $superadmin->id]);

            return redirect()->route('superadmin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid email or password']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['superadmin_logged_in', 'superadmin_id']);
        return redirect()->route('superadmin.login');
    }
}
