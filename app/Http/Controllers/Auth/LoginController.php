<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // Jika sudah login, redirect ke halaman sesuai role
        if (Auth::check()) {
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.products.index');
            }
            return redirect()->route('customer.transactions.index');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            // Regenerate session ID untuk keamanan
            session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended(route('admin.products.index'));
            }

            return redirect()->intended(route('customer.transactions.index'));
        }

        return back()->withErrors([
            'email' => 'Username atau Password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        // Logout user
        Auth::logout();

        // Invalidate session
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        // Hapus semua data session
        $request->session()->flush();

        // Redirect ke login
        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
