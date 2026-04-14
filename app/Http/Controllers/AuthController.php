<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'O campo e-mail é obrigatório.',
            'email.email' => 'Informe um e-mail válido.',
            'password.required' => 'O campo senha é obrigatório.',
        ]);

        $credentials = $request->only('email', 'password');

        if (!Auth::validate(['email' => $credentials['email'], 'password' => 'any'])) {
            $user = \App\Models\User::where('email', $credentials['email'])->first();
            if (!$user) {
                return back()->withErrors([
                    'email' => 'Usuário não encontrado.',
                ])->withInput($request->only('email'));
            }
        }

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'password' => 'Senha incorreta.',
            ])->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
