<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        // 2. Coba login pakai Auth::attempt (akan pakai hash otomatis)
        //    optional: $request->boolean('remember') untuk remember me
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // regenerate session untuk mencegah fixation
            $request->session()->regenerate();
            return redirect()->intended(route('books.index'));
        }

        // 3. Jika gagal, kembali dengan error (jangan kirim password kembali)
        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}