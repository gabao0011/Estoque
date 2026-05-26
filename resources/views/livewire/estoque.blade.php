<div>
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h3 class="fw-bold text-white mb-1">Controle de Estoque</h3>
            <p class="text-secondary mb-0">Gerencie entradas, saídas e aprovações de estoque</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-success rounded-pill px-3" wire:click="openModalEntrada">
                <i class="bi bi-plus-circle me-1"></i> Entrada
            </button>
            <button class="btn btn-warning rounded-pill px-3 text-white" wire:click="openModalSaida">
                <i class="bi bi-dash-circle me-1"></i> Saída
            </button>
            <button class="btn btn-outline-secondary rounded-pill px-3" wire:click="openModalNovoItem">
                <i class="bi bi-plus me-1"></i> Novo Item
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-lg-3 col-md-6">
            <div class="card bg-body-tertiary border-0 border-start border-primary border-4">
                <div class="card-body py-3">
                    <small class="text-secondary">Itens em Estoque</small>
                    <h2 class="fw-bold text-white mb-0">{{ $totalProdutos }}</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-body-tertiary border-0 border-start border-warning border-4">
                <div class="card-body py-3">
                    <small class="text-secondary">Pendentes</small>
                    <h2 class="fw-bold text-warning mb-0">0</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-body-tertiary border-0 border-start border-success border-4">
                <div class="card-body py-3">
                    <small class="text-secondary">Entradas (mês)</small>
                    <h2 class="fw-bold text-success mb-0">{{ $entradasMes }}</h2>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card bg-body-tertiary border-0 border-start border-danger border-4">
                <div class="card-body py-3">
                    <small class="text-secondary">Saídas (mês)</small>
                    <h2 class="fw-bold text-danger mb-0">{{ $saidasMes }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-pills bg-body-tertiary rounded-3 d-inline-flex p-1 mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'estoque' ? 'active' : 'text-secondary' }} rounded-2 px-3 py-2"
               href="#" wire:click.prevent="setTab('estoque')">Estoque</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'movimentacoes' ? 'active' : 'text-secondary' }} rounded-2 px-3 py-2"
               href="#" wire:click.prevent="setTab('movimentacoes')">Movimentações</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'ferramentas' ? 'active' : 'text-secondary' }} rounded-2 px-3 py-2"
               href="#" wire:click.prevent="setTab('ferramentas')">Ferramentas</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $activeTab === 'pecas' ? 'active' : 'text-secondary' }} rounded-2 px-3 py-2"
               href="#" wire:click.prevent="setTab('pecas')">Peças</a>
        </li>
    </ul>

    <!-- Tab: Estoque -->
    @if($activeTab === 'estoque')
        <!-- Search + Filter -->
        <div class="d-flex gap-2 mb-4 align-items-center">
            <div class="input-group flex-grow-1">
                <span class="input-group-text bg-body-tertiary border-secondary text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control bg-body-tertiary border-secondary text-light"
                       placeholder="Buscar itens..." wire:model.live.debounce.300ms="search">
            </div>
            <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-funnel"></i>
            </button>
            <select class="form-select bg-body-tertiary border-secondary text-light w-auto"
                    wire:model.live="categoryFilter">
                <option value="">Todas categorias</option>
                @foreach($allProdutos->pluck('marca')->unique() as $marca)
                    <option value="{{ $marca }}">{{ $marca }}</option>
                @endforeach
            </select>
        </div>

        <!-- Item List -->
        <div class="d-flex flex-column gap-3">
            @forelse($produtos as $produto)
                <div class="card bg-body-tertiary border-secondary">
                    <div class="card-body d-flex align-items-center py-3">
                        <div class="bg-body-secondary rounded-3 d-flex align-items-center justify-content-center text-secondary p-2">
                            <i class="bi bi-box-seam fs-5"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div>
                                <span class="fw-semibold text-white">{{ $produto->descricao }}</span>
                                <span class="badge bg-primary bg-opacity-25 text-primary ms-2">{{ $produto->marca }}</span>
                            </div>
                            <small class="text-secondary">R$ {{ number_format($produto->valor_unitario, 2, ',', '.') }} · Faixa etária: {{ $produto->faixa_etaria_minima }}</small>
                        </div>
                        <div class="text-end me-3">
                            <span class="fs-4 fw-bold text-white">{{ $produto->quantidade_estoque }}</span>
                            <div class="text-secondary small">un</div>
                        </div>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm text-secondary" title="Editar"
                                    wire:click="openModalEditar({{ $produto->id }})">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="btn btn-sm text-danger" title="Excluir"
                                    wire:click="openModalExcluir({{ $produto->id }})">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-secondary py-5">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Nenhum item encontrado.
                </div>
            @endforelse
        </div>
    @endif

    <!-- Tab: Movimentações -->
    @if($activeTab === 'movimentacoes')
        <div class="d-flex flex-column gap-3">
            @forelse($movimentacoes as $mov)
                <div class="card bg-body-tertiary border-secondary">
                    <div class="card-body d-flex align-items-center py-3">
                        <div class="bg-body-secondary rounded-3 d-flex align-items-center justify-content-center p-2">
                            @if($mov['tipo'] === 'entrada')
                                <i class="bi bi-arrow-down-circle text-success fs-5"></i>
                            @else
                                <i class="bi bi-arrow-up-circle text-danger fs-5"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div>
                                <span class="fw-semibold text-white">
                                    {{ $mov['tipo'] === 'entrada' ? 'Entrada' : 'Saída' }} - {{ $mov['item'] }}
                                </span>
                            </div>
                            <small class="text-secondary">{{ $mov['data'] }}</small>
                        </div>
                        <div class="text-end">
                            <span class="fs-4 fw-bold {{ $mov['tipo'] === 'entrada' ? 'text-success' : 'text-danger' }}">
                                {{ $mov['tipo'] === 'entrada' ? '+' : '-' }}{{ $mov['qtd'] }}
                            </span>
                            <div class="text-secondary small">un</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center text-secondary py-5">
                    <i class="bi bi-arrow-left-right fs-1 d-block mb-2"></i>
                    Nenhuma movimentação registrada ainda.
                </div>
            @endforelse
        </div>
    @endif

    <!-- Tab: Ferramentas -->
    @if($activeTab === 'ferramentas')
        <div class="text-center text-secondary py-5">
            <i class="bi bi-wrench fs-1 d-block mb-2"></i>
            Nenhuma ferramenta cadastrada.
        </div>
    @endif

    <!-- Tab: Peças -->
    @if($activeTab === 'pecas')
        <div class="text-center text-secondary py-5">
            <i class="bi bi-gear-wide-connected fs-1 d-block mb-2"></i>
            Nenhuma peça cadastrada.
        </div>
    @endif

    <!-- Modal: Entrada -->
    @if($showModalEntrada)
        <div class="modal fade show d-block" tabindex="-1" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content bg-body-tertiary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title text-white"><i class="bi bi-plus-circle text-success me-2"></i>Registrar Entrada</h5>
                        <button type="button" class="btn-close" wire:click="closeModalEntrada"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-secondary">Item</label>
                            <select class="form-select bg-body-secondary border-secondary text-light" wire:model="entradaItemId">
                                <option value="">Selecione...</option>
                                @foreach($allProdutos as $p)
                                    <option value="{{ $p->id }}">{{ $p->descricao }} ({{ $p->quantidade_estoque }} un)</option>
                                @endforeach
                            </select>
                            @error('entradaItemId') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Quantidade</label>
                            <input type="number" class="form-control bg-body-secondary border-secondary text-light" wire:model="entradaQtd" min="1">
                            @error('entradaQtd') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Data</label>
                            <input type="date" class="form-control bg-body-secondary border-secondary text-light" wire:model="entradaData">
                            @error('entradaData') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Observação</label>
                            <textarea class="form-control bg-body-secondary border-secondary text-light" wire:model="entradaObs" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" wire:click="closeModalEntrada">Cancelar</button>
                        <button type="button" class="btn btn-success" wire:click="salvarEntrada">Confirmar Entrada</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    <!-- Modal: Saída -->
    @if($showModalSaida)
        <div class="modal fade show d-block" tabindex="-1" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content bg-body-tertiary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title text-white"><i class="bi bi-dash-circle text-warning me-2"></i>Registrar Saída</h5>
                        <button type="button" class="btn-close" wire:click="closeModalSaida"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-secondary">Item</label>
                            <select class="form-select bg-body-secondary border-secondary text-light" wire:model="saidaItemId">
                                <option value="">Selecione...</option>
                                @foreach($allProdutos as $p)
                                    <option value="{{ $p->id }}">{{ $p->descricao }} ({{ $p->quantidade_estoque }} un)</option>
                                @endforeach
                            </select>
                            @error('saidaItemId') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Quantidade</label>
                            <input type="number" class="form-control bg-body-secondary border-secondary text-light" wire:model="saidaQtd" min="1">
                            @error('saidaQtd') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Data</label>
                            <input type="date" class="form-control bg-body-secondary border-secondary text-light" wire:model="saidaData">
                            @error('saidaData') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Motivo</label>
                            <select class="form-select bg-body-secondary border-secondary text-light" wire:model="saidaMotivo">
                                <option value="">Selecione...</option>
                                <option>Manutenção</option>
                                <option>Instalação</option>
                                <option>Substituição</option>
                                <option>Descarte</option>
                                <option>Outro</option>
                            </select>
                            @error('saidaMotivo') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Observação</label>
                            <textarea class="form-control bg-body-secondary border-secondary text-light" wire:model="saidaObs" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" wire:click="closeModalSaida">Cancelar</button>
                        <button type="button" class="btn btn-warning text-white" wire:click="salvarSaida">Confirmar Saída</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    <!-- Modal: Novo Item -->
    @if($showModalNovoItem)
        <div class="modal fade show d-block" tabindex="-1" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content bg-body-tertiary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title text-white"><i class="bi bi-plus me-2"></i>Novo Item</h5>
                        <button type="button" class="btn-close" wire:click="closeModalNovoItem"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-secondary">Descrição</label>
                            <input type="text" class="form-control bg-body-secondary border-secondary text-light" wire:model="novoNome">
                            @error('novoNome') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Marca</label>
                            <input type="text" class="form-control bg-body-secondary border-secondary text-light" wire:model="novoMarca">
                            @error('novoMarca') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Valor Unitário (R$)</label>
                            <input type="number" step="0.01" class="form-control bg-body-secondary border-secondary text-light" wire:model="novoValor">
                            @error('novoValor') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Quantidade Inicial</label>
                            <input type="number" class="form-control bg-body-secondary border-secondary text-light" wire:model="novoQtd" min="0">
                            @error('novoQtd') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Faixa Etária Mínima</label>
                            <input type="text" class="form-control bg-body-secondary border-secondary text-light" wire:model="novoFaixaEtaria">
                            @error('novoFaixaEtaria') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" wire:click="closeModalNovoItem">Cancelar</button>
                        <button type="button" class="btn btn-primary" wire:click="salvarNovoItem">Salvar Item</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    <!-- Modal: Editar Item -->
    @if($showModalEditar)
        <div class="modal fade show d-block" tabindex="-1" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content bg-body-tertiary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title text-white"><i class="bi bi-pencil me-2"></i>Editar Item</h5>
                        <button type="button" class="btn-close" wire:click="closeModalEditar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label text-secondary">Descrição</label>
                            <input type="text" class="form-control bg-body-secondary border-secondary text-light" wire:model="editarNome">
                            @error('editarNome') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Marca</label>
                            <input type="text" class="form-control bg-body-secondary border-secondary text-light" wire:model="editarMarca">
                            @error('editarMarca') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Valor Unitário (R$)</label>
                            <input type="number" step="0.01" class="form-control bg-body-secondary border-secondary text-light" wire:model="editarValor">
                            @error('editarValor') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Quantidade</label>
                            <input type="number" class="form-control bg-body-secondary border-secondary text-light" wire:model="editarQtd" min="0">
                            @error('editarQtd') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Faixa Etária Mínima</label>
                            <input type="text" class="form-control bg-body-secondary border-secondary text-light" wire:model="editarFaixaEtaria">
                            @error('editarFaixaEtaria') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" wire:click="closeModalEditar">Cancelar</button>
                        <button type="button" class="btn btn-primary" wire:click="salvarEditar">Salvar Alterações</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    <!-- Modal: Confirmar Exclusão -->
    @if($showModalExcluir)
        <div class="modal fade show d-block" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content bg-body-tertiary">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title text-white"><i class="bi bi-trash3 text-danger me-2"></i>Excluir Item</h5>
                        <button type="button" class="btn-close" wire:click="closeModalExcluir"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">Deseja realmente excluir <strong class="text-white">{{ $excluirNome }}</strong>?</p>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary" wire:click="closeModalExcluir">Cancelar</button>
                        <button type="button" class="btn btn-danger" wire:click="confirmarExcluir">Excluir</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
    @endif

    <!-- Toast -->
    @if($showToast)
        <div class="position-fixed bottom-0 end-0 p-3" wire:click="dismissToast">
            <div class="toast show align-items-center border-0 text-bg-{{ $toastType }}" role="alert">
                <div class="d-flex">
                    <div class="toast-body">{{ $toastMessage }}</div>
                    <button type="button" class="btn-close me-2 m-auto" wire:click="dismissToast"></button>
                </div>
            </div>
        </div>
    @endif
</div>
