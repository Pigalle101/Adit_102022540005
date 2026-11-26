<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return Auth::user()->role === 'member'
                ? redirect()->route('profile')
                : redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
public function showRegister()
{
    return view('register');
}

public function register(Request $request)
{
    $validated = $request->validate([
        'name'     => 'required',
        'email'    => 'required|email|unique:users',
        'phone'    => 'required',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name'     => $validated['name'],
        'email'    => $validated['email'],
        'phone'    => $validated['phone'],
        'password' => Hash::make($validated['password']),
        'role'     => 'member',
        'level'    => 'Basic',
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('profile');
}
}