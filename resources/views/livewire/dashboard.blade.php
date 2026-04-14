<div>
    <div class="row mb-4">
        <div class="col-12">
            <h2><i class="bi bi-speedometer2"></i> Painel Principal</h2>
            <p class="text-muted">Bem-vindo(a), <strong>{{ Auth::user()->name }}</strong>!</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-primary">
                <div class="card-body text-center">
                    <i class="bi bi-box display-4 text-primary"></i>
                    <h5 class="card-title mt-3">Total de Produtos</h5>
                    <p class="display-6 fw-bold text-primary">{{ \App\Models\Produto::count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-warning">
                <div class="card-body text-center">
                    <i class="bi bi-exclamation-triangle display-4 text-warning"></i>
                    <h5 class="card-title mt-3">Estoque Baixo</h5>
                    <p class="display-6 fw-bold text-warning">
                        {{ \App\Models\Produto::whereColumn('quantidade', '<', 'estoque_minimo')->count() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-success">
                <div class="card-body text-center">
                    <i class="bi bi-arrow-left-right display-4 text-success"></i>
                    <h5 class="card-title mt-3">Movimentações</h5>
                    <p class="display-6 fw-bold text-success">{{ \App\Models\Movimentacao::count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4 g-4">
        <div class="col-md-6">
            <a href="{{ route('produtos') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-box-seam display-5 text-primary me-3"></i>
                        <div>
                            <h5 class="card-title mb-1">Cadastro de Produtos</h5>
                            <p class="text-muted mb-0">Adicionar, editar e excluir produtos</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('gestao-estoque') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-clipboard-data display-5 text-success me-3"></i>
                        <div>
                            <h5 class="card-title mb-1">Gestão de Estoque</h5>
                            <p class="text-muted mb-0">Registrar entradas e saídas de estoque</p>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    @php
        $alertas = \App\Models\Produto::whereColumn('quantidade', '<', 'estoque_minimo')->get();
    @endphp

    @if ($alertas->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-warning shadow-sm">
                    <h5><i class="bi bi-exclamation-triangle-fill"></i> Alertas de Estoque Mínimo</h5>
                    <ul class="mb-0">
                        @foreach ($alertas as $produto)
                            <li>
                                <strong>{{ $produto->nome }}</strong> -
                                Quantidade: {{ $produto->quantidade }} |
                                Mínimo: {{ $produto->estoque_minimo }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif
</div>
