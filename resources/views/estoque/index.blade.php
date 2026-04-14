@extends('layouts.app')

@section('title', 'Gestão de Estoque')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-graph-up-arrow"></i> Gestão de Estoque</h2>
    <a href="{{ route('home') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="row">
    {{-- Formulário de Movimentação --}}
    <div class="col-md-5 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-arrow-left-right"></i> Registrar Movimentação</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('estoque.movimentar') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="produto_id" class="form-label">Produto <span class="text-danger">*</span></label>
                        <select class="form-select @error('produto_id') is-invalid @enderror"
                                id="produto_id"
                                name="produto_id"
                                required>
                            <option value="">Selecione um produto...</option>
                            @foreach($produtos as $produto)
                                <option value="{{ $produto->id }}"
                                        {{ old('produto_id') == $produto->id ? 'selected' : '' }}>
                                    {{ $produto->nome }} (Estoque: {{ $produto->quantidade_estoque }})
                                </option>
                            @endforeach
                        </select>
                        @error('produto_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio"
                                       name="tipo" id="tipo_entrada" value="entrada"
                                       {{ old('tipo', 'entrada') == 'entrada' ? 'checked' : '' }}>
                                <label class="form-check-label text-success fw-bold" for="tipo_entrada">
                                    <i class="bi bi-arrow-down-circle"></i> Entrada
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio"
                                       name="tipo" id="tipo_saida" value="saida"
                                       {{ old('tipo') == 'saida' ? 'checked' : '' }}>
                                <label class="form-check-label text-danger fw-bold" for="tipo_saida">
                                    <i class="bi bi-arrow-up-circle"></i> Saída
                                </label>
                            </div>
                        </div>
                        @error('tipo')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quantidade" class="form-label">Quantidade <span class="text-danger">*</span></label>
                        <input type="number"
                               class="form-control @error('quantidade') is-invalid @enderror"
                               id="quantidade"
                               name="quantidade"
                               value="{{ old('quantidade') }}"
                               min="1"
                               placeholder="Informe a quantidade"
                               required>
                        @error('quantidade')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="data" class="form-label">Data <span class="text-danger">*</span></label>
                        <input type="date"
                               class="form-control @error('data') is-invalid @enderror"
                               id="data"
                               name="data"
                               value="{{ old('data', date('Y-m-d')) }}"
                               required>
                        @error('data')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg"></i> Registrar Movimentação
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Tabela de Produtos (Estoque Atual) --}}
    <div class="col-md-7 mb-4">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0"><i class="bi bi-list-ol"></i> Estoque Atual (Ordem Alfabética)</h5>
            </div>
            <div class="card-body">
                @if($produtos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th class="text-center">Estoque</th>
                                    <th class="text-center">Mínimo</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produtos as $produto)
                                <tr>
                                    <td>{{ $produto->nome }}</td>
                                    <td class="text-center">
                                        <span class="fw-bold {{ $produto->estoqueBaixo() ? 'text-danger' : 'text-success' }}">
                                            {{ $produto->quantidade_estoque }}
                                        </span>
                                    </td>
                                    <td class="text-center">{{ $produto->estoque_minimo }}</td>
                                    <td class="text-center">
                                        @if($produto->estoqueBaixo())
                                            <span class="badge bg-danger">
                                                <i class="bi bi-exclamation-triangle"></i> Abaixo do mínimo!
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> Normal
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Alertas de estoque baixo --}}
                    @php
                        $produtosBaixos = $produtos->filter(fn($p) => $p->estoqueBaixo());
                    @endphp
                    @if($produtosBaixos->count() > 0)
                        <div class="alert alert-warning mt-3 mb-0">
                            <h6 class="alert-heading">
                                <i class="bi bi-exclamation-triangle-fill"></i> Alertas de Estoque Mínimo
                            </h6>
                            <ul class="mb-0">
                                @foreach($produtosBaixos as $p)
                                    <li>
                                        <strong>{{ $p->nome }}</strong> — Estoque atual: {{ $p->quantidade_estoque }} (mínimo: {{ $p->estoque_minimo }})
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox display-4 text-muted"></i>
                        <p class="text-muted mt-2">Nenhum produto cadastrado.</p>
                        <a href="{{ route('produtos.create') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg"></i> Cadastrar Produto
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
