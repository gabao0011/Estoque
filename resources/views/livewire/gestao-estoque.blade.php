<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-arrow-left-right"></i> Gestão de Estoque</h2>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-slash-minus"></i> Registrar Movimentação</h5>
                </div>
                <div class="card-body">
                    @if ($alerta)
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill"></i> {{ $alerta }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($sucesso)
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> {{ $sucesso }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form wire:submit="registrar">
                        <div class="mb-3">
                            <label for="id_produto" class="form-label">Produto</label>
                            <select class="form-select @error('id_produto') is-invalid @enderror"
                                    id="id_produto" wire:model="id_produto">
                                <option value="">Selecione um produto...</option>
                                @foreach ($produtos as $produto)
                                    <option value="{{ $produto->id_produto }}">
                                        {{ $produto->nome }} (Estoque: {{ $produto->quantidade }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_produto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo de Movimentação</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo"
                                           id="tipo_entrada" value="entrada" wire:model="tipo">
                                    <label class="form-check-label text-success fw-bold" for="tipo_entrada">
                                        <i class="bi bi-arrow-down-circle"></i> Entrada
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tipo"
                                           id="tipo_saida" value="saida" wire:model="tipo">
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
                            <label for="quantidade" class="form-label">Quantidade</label>
                            <input type="number" min="1"
                                   class="form-control @error('quantidade') is-invalid @enderror"
                                   id="quantidade" wire:model="quantidade" placeholder="Digite a quantidade">
                            @error('quantidade')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="data" class="form-label">Data</label>
                            <input type="date" class="form-control @error('data') is-invalid @enderror"
                                   id="data" wire:model="data">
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

        <div class="col-md-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Produtos em Estoque</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produto</th>
                                <th class="text-center">Quantidade</th>
                                <th class="text-center">Mínimo</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produtos as $produto)
                                <tr>
                                    <td>{{ $produto->nome }}</td>
                                    <td class="text-center">{{ $produto->quantidade }}</td>
                                    <td class="text-center">{{ $produto->estoque_minimo }}</td>
                                    <td class="text-center">
                                        @if ($produto->estoqueAbaixoMinimo())
                                            <span class="badge bg-danger">
                                                <i class="bi bi-exclamation-triangle"></i> Abaixo do mínimo
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i> OK
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Últimas Movimentações</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Data</th>
                                <th>Produto</th>
                                <th>Tipo</th>
                                <th class="text-center">Quantidade</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($movimentacoes as $mov)
                                <tr>
                                    <td>{{ $mov->data->format('d/m/Y') }}</td>
                                    <td>{{ $mov->produto->nome ?? 'N/A' }}</td>
                                    <td>
                                        @if ($mov->tipo === 'entrada')
                                            <span class="badge bg-success">
                                                <i class="bi bi-arrow-down-circle"></i> Entrada
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="bi bi-arrow-up-circle"></i> Saída
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $mov->quantidade }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        Nenhuma movimentação registrada.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
