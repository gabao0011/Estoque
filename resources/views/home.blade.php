@extends('layouts.app')

@section('title', 'Início - Sistema de Estoque')

@push('styles')
<style>
    .welcome-section {
        text-align: center;
        padding: 40px 0;
    }
    .welcome-section h2 {
        font-size: 2rem;
        color: #333;
    }
    .menu-card {
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .menu-card .card-body {
        padding: 40px 20px;
        text-align: center;
    }
    .menu-card i {
        font-size: 3.5rem;
        margin-bottom: 15px;
    }
    .menu-card h5 {
        font-size: 1.3rem;
        font-weight: bold;
    }
    .btn-logout {
        margin-top: 30px;
    }
</style>
@endpush

@section('content')
<div class="welcome-section">
    <h2>👋 Bem-vindo, {{ Auth::user()->name }}!</h2>
    <p class="text-muted">Selecione uma opção abaixo para começar</p>
</div>

<div class="row justify-content-center g-4 mb-4">
    <div class="col-md-4">
        <a href="{{ route('produtos.index') }}" class="text-decoration-none">
            <div class="card menu-card">
                <div class="card-body text-primary">
                    <i class="bi bi-box-seam d-block"></i>
                    <h5>Cadastro de Produtos</h5>
                    <p class="text-muted mb-0">Gerenciar produtos da loja</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <a href="{{ route('estoque.index') }}" class="text-decoration-none">
            <div class="card menu-card">
                <div class="card-body text-success">
                    <i class="bi bi-graph-up-arrow d-block"></i>
                    <h5>Gestão de Estoque</h5>
                    <p class="text-muted mb-0">Controlar entradas e saídas</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-4">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-decoration-none border-0 bg-transparent p-0 w-100">
                <div class="card menu-card">
                    <div class="card-body text-danger">
                        <i class="bi bi-box-arrow-right d-block"></i>
                        <h5>Logout</h5>
                        <p class="text-muted mb-0">Sair do sistema</p>
                    </div>
                </div>
            </button>
        </form>
    </div>
</div>
@endsection
