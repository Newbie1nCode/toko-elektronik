<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminaye\Support\Facades\Auth;

class UserLoginController extends Controller
{
    //
    public function showLoginForm(){
        return view('auth.users.login');
    }
    public function login(Request $request){
        $credetials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $attempt = Auth::attempt([
            'email' => $credetials['email'],
            'password' => $credetials['password'],
            'role' => 'user'

        ], $request->boolean('remember'));

        if($attempt){
            $request->session()->regenerate();
            return redirect()->intended(route('user.home'));
        }
        return back()->withErrors([
            'email' => 'Login Gagal, Periksa Email/Password atau pastikan ini akun user'
        ])->withInput();
    }
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
