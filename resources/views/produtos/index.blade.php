@extends('layouts.app')

@section('title', 'Cadastro de Produtos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-box-seam"></i> Cadastro de Produtos</h2>
    <div>
        <a href="{{ route('home') }}" class="btn btn-secondary me-2">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
        <a href="{{ route('produtos.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Novo Produto
        </a>
    </div>
</div>

{{-- Busca --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('produtos.index') }}" class="row g-3 align-items-end">
            <div class="col-md-10">
                <label for="busca" class="form-label">
                    <i class="bi bi-search"></i> Buscar produto por nome
                </label>
                <input type="text"
                       class="form-control"
                       id="busca"
                       name="busca"
                       value="{{ request('busca') }}"
                       placeholder="Digite o nome do produto...">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Tabela de Produtos --}}
<div class="card">
    <div class="card-body">
        @if($produtos->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <th>Estoque Mínimo</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produtos as $produto)
                        <tr class="{{ $produto->estoqueBaixo() ? 'table-warning' : '' }}">
                            <td>{{ $produto->id }}</td>
                            <td>
                                {{ $produto->nome }}
                                @if($produto->estoqueBaixo())
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-exclamation-triangle"></i> Estoque baixo
                                    </span>
                                @endif
                            </td>
                            <td>R$ {{ number_format($produto->valor_unitario, 2, ',', '.') }}</td>
                            <td>{{ $produto->quantidade_estoque }}</td>
                            <td>{{ $produto->estoque_minimo }}</td>
                            <td class="text-center">
                                <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="bi bi-pencil"></i> Editar
                                </a>
                                <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este produto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                        <i class="bi bi-trash"></i> Excluir
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted"></i>
                <p class="text-muted mt-3">Nenhum produto encontrado.</p>
                <a href="{{ route('produtos.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Cadastrar primeiro produto
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
