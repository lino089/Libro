<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // 1. Login
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credential = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credential)) {
            if(!$request->user()->is_active){
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda telah dinonaktifkan. Silahkan hubungi admin.'
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            $target = match ($request->user()->role){
                'admin' => route('admin.dashboard'),
                default => route('user.dashboard')
            };
            return redirect($target);
        }

        return back()->withErrors([
            'email' => 'Email atau Password yang anda masukan tidak valid'
        ])->onlyInput('email');
    }

    // 2. Register
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $credential = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'alamat' => 'required|string|max:255',
            'no_telp' => 'required|string|max:15'
        ]);

        $user = User::create([
            'name' => $credential['name'],
            'email' => $credential['email'],
            'password' => $credential['password'],
            'alamat' => $credential['alamat'],
            'no_telp' => $credential['no_telp'],
            'role' => 'user'
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    // 3. Logout
    public function logout(){
        Auth::logout();

        return redirect()->route('login');
    }

}
