<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('name', $request->username)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));
        return redirect()->route('dashboard');
    }

    public function showRegister()
    {
        if (Auth::check()) return redirect()->route('dashboard');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username'  => 'required|string|min:4|max:30|alpha_num|unique:users,name',
            'nama'      => 'required|string|max:100',
            'password'  => 'required|string|min:6|confirmed',
            'role'      => 'required|in:guru,murid',
            'guru_code' => 'nullable|string',
        ]);

        if ($request->role === 'guru') {
            if ($request->guru_code !== config('chemeddu.guru_secret', 'CHEM2026')) {
                return back()->withErrors(['guru_code' => 'Kode guru salah!'])->withInput();
            }
        }

        $user = User::create([
            'name'     => $request->username,
            'nama'     => $request->nama,
            'email'    => $request->username . '@chemeddu.local',
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
