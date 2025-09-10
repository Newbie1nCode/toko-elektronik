<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLoginController extends Controller
{
    // Tampilkan form login user
    public function showLoginForm()
    {
        return view('auth.users.login');
    }

    // Proses login user
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Coba login
        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {

            $user = auth()->user();

            // Cek role harus 'user'
            if ($user->role !== 'user') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Login gagal, ini bukan akun user'
                ])->withInput();
            }

            // Regenerate session dan redirect ke home
            $request->session()->regenerate();
            return redirect()->intended(route('user.home'));
        }

        // Jika gagal
        return back()->withErrors([
            'email' => 'Login gagal, periksa email/password'
        ])->withInput();
    }

    // Logout user
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('users.login');
    }
}
