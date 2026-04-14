<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-box"></i> Cadastro de Produtos</h2>
        <button wire:click="abrirModal" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Adicionar Produto
        </button>
    </div>

    @if (session()->has('mensagem'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('mensagem') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" placeholder="Buscar produto por nome..."
                       wire:model.live="busca">
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Estoque Mín.</th>
                        <th>Status</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produtos as $produto)
                        <tr>
                            <td>{{ $produto->id_produto }}</td>
                            <td>{{ $produto->nome }}</td>
                            <td>{{ $produto->descricao }}</td>
                            <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                            <td>{{ $produto->quantidade }}</td>
                            <td>{{ $produto->estoque_minimo }}</td>
                            <td>
                                @if ($produto->estoqueAbaixoMinimo())
                                    <span class="badge bg-danger">
                                        <i class="bi bi-exclamation-triangle"></i> Baixo
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i> OK
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button wire:click="editar({{ $produto->id_produto }})"
                                        class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i> Editar
                                </button>
                                <button wire:click="excluir({{ $produto->id_produto }})"
                                        wire:confirm="Tem certeza que deseja excluir este produto?"
                                        class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i> Excluir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-inbox display-6"></i>
                                <p class="mt-2">Nenhum produto encontrado.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($mostrarModal)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="bi bi-{{ $editandoId ? 'pencil' : 'plus-circle' }}"></i>
                            {{ $editandoId ? 'Editar Produto' : 'Novo Produto' }}
                        </h5>
                        <button type="button" class="btn-close" wire:click="fecharModal"></button>
                    </div>
                    <form wire:submit="salvar">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome</label>
                                <input type="text" class="form-control @error('nome') is-invalid @enderror"
                                       id="nome" wire:model="nome" placeholder="Nome do produto">
                                @error('nome')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="descricao" class="form-label">Descrição</label>
                                <textarea class="form-control @error('descricao') is-invalid @enderror"
                                          id="descricao" wire:model="descricao" rows="2"
                                          placeholder="Descrição do produto"></textarea>
                                @error('descricao')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="preco" class="form-label">Preço (R$)</label>
                                    <input type="number" step="0.01" min="0"
                                           class="form-control @error('preco') is-invalid @enderror"
                                           id="preco" wire:model="preco" placeholder="0,00">
                                    @error('preco')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="quantidade" class="form-label">Quantidade</label>
                                    <input type="number" min="0"
                                           class="form-control @error('quantidade') is-invalid @enderror"
                                           id="quantidade" wire:model="quantidade" placeholder="0">
                                    @error('quantidade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="estoque_minimo" class="form-label">Estoque Mín.</label>
                                    <input type="number" min="0"
                                           class="form-control @error('estoque_minimo') is-invalid @enderror"
                                           id="estoque_minimo" wire:model="estoque_minimo" placeholder="0">
                                    @error('estoque_minimo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="fecharModal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> {{ $editandoId ? 'Atualizar' : 'Salvar' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
