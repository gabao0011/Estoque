<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $senha = '';

    public string $erro = '';

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'senha' => 'required',
        ], [
            'email.required' => 'O campo email é obrigatório.',
            'email.email' => 'Digite um email válido.',
            'senha.required' => 'O campo senha é obrigatório.',
        ]);

        if (Auth::attempt(['email' => $this->email, 'password' => $this->senha])) {
            session()->regenerate();

            return redirect()->route('dashboard');
        }

        $this->erro = 'Usuário ou senha inválidos';
    }

    public function render()
    {
        return view('livewire.login')->layout('layouts.guest');
    }
}
