<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidationValidator; // This alias is not used, can be removed if not needed.
use Illuminate\Support\Facades\Log; // Import the Log facade

class AuthController extends Controller
{
    public function register(){
        // Ensure logActivity is properly defined or comment it out for now if it's causing issues
        logActivity('Register Page View', 'Authentication', 'Users opened the registration page');
        return view('authentication.register');
    }

public function createUser(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:20|unique:users,name',
        'email' => 'required|string|email|max:255|unique:users,email',
        'password' => 'required|string|min:8|max:20|confirmed',
        'profile' => 'required|image|mimes:jpg,jpeg,png|max:1024',
    ]);

    // upload profile
    $image = $request->file('profile');
    $filename = time() . '-' . $image->getClientOriginalName();
    $image->move(public_path('image'), $filename);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'email_verified_at' => now(),
        'password' => Hash::make($data['password']),
        'profile' => $filename,
    ]);

    // ✅ optional: auto-login after register (good for ecommerce)
    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->intended('/')->with('success', 'Account created successfully!');
}



    public function login(){
        // Ensure logActivity is properly defined or comment it out for now if it's causing issues
        logActivity('Login Page View', 'Authentication', 'Users opened the login page');
        return view('authentication.login');
    }

  public function submitLogin(Request $request)
{
    $request->validate([
        'name_email' => 'required',
        'password' => 'required'
    ]);

    $login = $request->name_email;
    $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

    if (Auth::attempt([$field => $login, 'password' => $request->password], $request->boolean('remember'))) {
        $request->session()->regenerate();
       return redirect()->intended('/')->with('success', 'Login Successfully');

    }

    return back()->with('error', 'Login Failed');
}



    public function logout(){
        // Ensure logActivity is properly defined or comment it out for now if it's causing issues
        logActivity('Logout View', 'Authentication', 'Users opened the logout confirmation page');
        return view('dashboard.logout');
    }

   public function submitLogout(Request $request)
{
    Log::info('User attempting to logout. User ID (if available): ' . Auth::id());

    Auth::logout();

    // Invalidate the session
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    Log::info('User logged out successfully.');

    return redirect()->route('login')->with('success', 'Logout Success');
}

}