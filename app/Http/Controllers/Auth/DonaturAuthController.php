<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password; // [SECURITY FIX] password complexity

class DonaturAuthController extends Controller
{
    public function showLogin()
    {
        $setting = \App\Models\PengaturanSitus::getSetting();
        return view('login', compact('setting'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Admin diarahkan ke panel admin
            if (Auth::user()->role === 'admin') {
                return redirect('/admin');
            }

            return redirect()->intended(route('donatur.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        $setting = \App\Models\PengaturanSitus::getSetting();
        return view('auth.register', compact('setting'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            // [SECURITY FIX] Minimal 8 karakter, harus ada huruf + angka,
            // dan dicek terhadap daftar password yang pernah bocor (Have I Been Pwned).
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()->uncompromised()],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'donatur',
        ]);

        Auth::login($user);

        return redirect()->route('donatur.dashboard')->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $user->name . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Berhasil logout.');
    }
}