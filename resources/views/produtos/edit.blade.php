@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-pencil-square"></i> Editar Produto</h2>
    <a href="{{ route('produtos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('produtos.update', $produto->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nome" class="form-label">Nome do Produto <span class="text-danger">*</span></label>
                <input type="text"
                       class="form-control @error('nome') is-invalid @enderror"
                       id="nome"
                       name="nome"
                       value="{{ old('nome', $produto->nome) }}"
                       required>
                @error('nome')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="valor_unitario" class="form-label">Preço (R$) <span class="text-danger">*</span></label>
                    <input type="number"
                           class="form-control @error('valor_unitario') is-invalid @enderror"
                           id="valor_unitario"
                           name="valor_unitario"
                           value="{{ old('valor_unitario', $produto->valor_unitario) }}"
                           step="0.01"
                           min="0.01"
                           required>
                    @error('valor_unitario')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="quantidade_estoque" class="form-label">Estoque <span class="text-danger">*</span></label>
                    <input type="number"
                           class="form-control @error('quantidade_estoque') is-invalid @enderror"
                           id="quantidade_estoque"
                           name="quantidade_estoque"
                           value="{{ old('quantidade_estoque', $produto->quantidade_estoque) }}"
                           min="0"
                           required>
                    @error('quantidade_estoque')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4 mb-3">
                    <label for="estoque_minimo" class="form-label">Estoque Mínimo</label>
                    <input type="number"
                           class="form-control @error('estoque_minimo') is-invalid @enderror"
                           id="estoque_minimo"
                           name="estoque_minimo"
                           value="{{ old('estoque_minimo', $produto->estoque_minimo) }}"
                           min="0">
                    @error('estoque_minimo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição</label>
                <textarea class="form-control"
                          id="descricao"
                          name="descricao"
                          rows="3">{{ old('descricao', $produto->descricao) }}</textarea>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('produtos.index') }}" class="btn btn-light me-2">Cancelar</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg"></i> Atualizar Produto
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
