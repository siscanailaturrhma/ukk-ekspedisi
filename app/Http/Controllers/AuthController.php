<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required']);

        if (!Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $r->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/login');
    }

    public function gantiPassword(Request $r)
    {
        $r->validate([
            'password_lama' => 'required|current_password',
            'password_baru' => 'required|min:8|confirmed|different:password_lama',
        ], [
            'password_lama.current_password' => 'Password lama salah.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password tidak cocok.',
            'password_baru.different' => 'Password baru harus berbeda dari yang lama.',
        ]);

        $r->user()->update(['password' => $r->password_baru]); 
        return redirect('/dashboard')->with('sukses', 'Password berhasil diubah.');
    }
}