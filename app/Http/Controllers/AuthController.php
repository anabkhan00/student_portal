<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Show registration page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle normal registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:student,teacher,admin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Auth::login($user);

        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            default => redirect()->route('student.dashboard'),
        };
    }

    // Show login page
    public function showLogin()
    {
        
        return view('auth.login');
    }

    // Handle normal login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            return match($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'teacher' => redirect()->route('teacher.dashboard'),
                'student' => redirect()->route('student.dashboard'),
            };
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // Redirect to Google login with role
    public function redirectToGoogle(Request $request)
    {
        
        $role = $request->query('role'); // get role from query param
        if($role) {
            session(['role' => $role]); // store role in session for callback
            // dd(session('role'));
        }
        return Socialite::driver('google')->redirect();
    }

    // Handle Google callback
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Find existing user or create new
            $user = User::firstOrNew(['email' => $googleUser->getEmail()]);
            $user->name = $googleUser->getName();
            $user->google_id = $googleUser->getId();

            if(!$user->id){
                $user->password = bcrypt(Str::random(16)); // random password
                $user->role = session('role') ?? null; // use role from session if exists
            }

            $user->save();

            Auth::login($user);

            // If role still empty, show role selection modal
            if(empty($user->role)){
                return redirect()->route('login')->with('select_role', true);
            }

            // Redirect based on role
            return match($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'teacher' => redirect()->route('teacher.dashboard'),
                'student' => redirect()->route('student.dashboard'),
            };

        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Google login failed: ' . $e->getMessage());
        }
    }

    // Show role selection page (optional, mostly modal triggers via session)
    public function showRoleSelect()
    {
        return view('auth.select-role'); // optional blade for modal
    }

    // Update role via AJAX after Google login
    public function setRole(Request $request)
    {
        $request->validate([
            'role' => 'required|in:student,teacher,admin',
        ]);

        $user = Auth::user();
        $user->role = $request->role;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Role updated successfully'
        ]);
    }
}
