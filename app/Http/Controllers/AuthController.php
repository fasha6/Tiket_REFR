<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(){ return view('auth.login'); }
    public function showRegister(){ return view('auth.register'); }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('success', 'Login berhasil.');
        }
        return back()->with('error', 'Email atau password salah.');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:100', 'email' => 'required|email|unique:users,email',
            'no_hp' => 'required|string|max:20', 'password' => 'required|min:6|confirmed'
        ]);
        $role = Role::where('nama_role', 'Pembeli')->first();
        User::create(['id_role' => $role->id, 'nama_lengkap' => $data['nama_lengkap'], 'email' => $data['email'], 'no_hp' => $data['no_hp'], 'password' => Hash::make($data['password']), 'status_user' => 'Aktif']);
        return redirect()->route('login')->with('success', 'Register berhasil, silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Logout berhasil.');
    }
}
