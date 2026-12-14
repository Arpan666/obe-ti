<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** UC-01 Login */
    public function form()
    {
        return view('auth.login');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required']]);

        if (Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'aktif' => true], $request->boolean('ingat'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withInput($request->only('email'))->withErrors(['email' => 'Email atau kata sandi salah, atau akun tidak aktif.']);
    }

    /** UC-02 Logout */
    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function akun()
    {
        return view('akun.index');
    }

    public function simpanAkun(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);
        $request->user()->update(['password' => $request->password]);

        return back()->with('sukses', 'Kata sandi diperbarui.');
    }
}
