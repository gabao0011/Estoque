@extends('layouts.app')

@section('title', 'Login - Sistema de Estoque')

@push('styles')
<style>
    body {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .container {
        margin-top: 0 !important;
    }
    .login-card {
        max-width: 420px;
        margin: 0 auto;
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .login-header {
        background: #343a40;
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 30px;
        text-align: center;
    }
    .login-header i {
        font-size: 3rem;
        margin-bottom: 10px;
    }
    .login-body {
        padding: 30px;
    }
    .btn-entrar {
        width: 100%;
        padding: 12px;
        font-size: 1.1rem;
        font-weight: bold;
    }
</style>
@endpush

@section('content')
<div class="card login-card">
    <div class="login-header">
        <i class="bi bi-box-seam d-block"></i>
        <h3 class="mb-0">Sistema de Estoque</h3>
        <small class="text-light">Faça login para continuar</small>
    </div>
    <div class="login-body">
        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="bi bi-envelope"></i> E-mail
                </label>
                <input type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="seu@email.com"
                       required
                       autofocus>
                @error('email')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">
                    <i class="bi bi-lock"></i> Senha
                </label>
                <input type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       id="password"
                       name="password"
                       placeholder="Digite sua senha"
                       required>
                @error('password')
                    <div class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-entrar">
                <i class="bi bi-box-arrow-in-right"></i> Entrar
            </button>
        </form>
    </div>
</div>
@endsection
