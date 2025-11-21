<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MultiAuthController extends Controller
{
    /**
     * Tampilkan form login gabungan.
     */
    public function showLogin(): View
    {
        return view('login');
    }

    /**
     * Proses login berdasarkan guard yang dipilih.
     */
    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'in:admin,seller,buyer'],
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $guard = $data['role'];
        $remember = $request->boolean('remember');
        $credentials = $request->only('email', 'password');

        if (Auth::guard($guard)->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended("/{$guard}/dashboard");
        }

        return back()
            ->withInput($request->only('email', 'role', 'remember'))
            ->withErrors(['email' => 'Login gagal untuk peran yang dipilih.']);
    }

    /**
     * Logout guard tertentu atau semua jika tidak ditentukan.
     */
    public function logout(Request $request): RedirectResponse
    {
        $role = $request->input('role');
        $guards = $role ? [$role] : ['admin', 'seller', 'buyer'];

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
