<?php

namespace App\Livewire;

use App\Models\Produto;
use App\Models\Entrada;
use App\Models\Saida;
use Livewire\Component;

class Estoque extends Component
{
    // Tab
    public string $activeTab = 'estoque';

    // Search & Filter
    public string $search = '';
    public string $categoryFilter = '';

    // Entrada
    public bool $showModalEntrada = false;
    public string $entradaItemId = '';
    public int $entradaQtd = 1;
    public string $entradaData = '';
    public string $entradaObs = '';

    // Saída
    public bool $showModalSaida = false;
    public string $saidaItemId = '';
    public int $saidaQtd = 1;
    public string $saidaData = '';
    public string $saidaMotivo = '';
    public string $saidaObs = '';

    // Novo Item
    public bool $showModalNovoItem = false;
    public string $novoNome = '';
    public string $novoCategoria = '';
    public string $novoLocal = '';
    public int $novoQtd = 0;
    public string $novoMarca = '';
    public string $novoValor = '0';
    public string $novoFaixaEtaria = '0';

    // Editar Item
    public bool $showModalEditar = false;
    public ?int $editarId = null;
    public string $editarNome = '';
    public string $editarCategoria = '';
    public string $editarLocal = '';
    public int $editarQtd = 0;
    public string $editarMarca = '';
    public string $editarValor = '0';
    public string $editarFaixaEtaria = '0';

    // Excluir
    public bool $showModalExcluir = false;
    public ?int $excluirId = null;
    public string $excluirNome = '';

    // Toast
    public string $toastMessage = '';
    public string $toastType = 'success';
    public bool $showToast = false;

    public function mount(): void
    {
        $this->entradaData = date('Y-m-d');
        $this->saidaData = date('Y-m-d');
    }

    public function render()
    {
        $query = Produto::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('descricao', 'like', '%' . $this->search . '%')
                  ->orWhere('marca', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoryFilter) {
            $query->where('marca', $this->categoryFilter);
        }

        $produtos = $query->get();
        $totalProdutos = Produto::count();

        $entradasMes = Entrada::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $saidasMes = Saida::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $movimentacoes = collect();
        $entradas = Entrada::with([])->orderBy('created_at', 'desc')->get()->map(function ($e) {
            $produto = Produto::find($e->id_produto);
            return [
                'tipo' => 'entrada',
                'item' => $produto ? $produto->descricao : 'Produto #' . $e->id_produto,
                'qtd' => $e->quantidade,
                'data' => $e->created_at->format('d/m/Y H:i'),
                'created_at' => $e->created_at,
            ];
        });
        $saidas = Saida::with([])->orderBy('created_at', 'desc')->get()->map(function ($s) {
            $produto = Produto::find($s->id_produto);
            return [
                'tipo' => 'saida',
                'item' => $produto ? $produto->descricao : 'Produto #' . $s->id_produto,
                'qtd' => $s->quantidade,
                'data' => $s->created_at->format('d/m/Y H:i'),
                'created_at' => $s->created_at,
            ];
        });
        $movimentacoes = $entradas->concat($saidas)->sortByDesc('created_at')->values();

        $allProdutos = Produto::all();

        return view('livewire.estoque', [
            'produtos' => $produtos,
            'totalProdutos' => $totalProdutos,
            'entradasMes' => $entradasMes,
            'saidasMes' => $saidasMes,
            'movimentacoes' => $movimentacoes,
            'allProdutos' => $allProdutos,
        ]);
    }

    // Tab
    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    // Entrada
    public function openModalEntrada(): void
    {
        $this->reset(['entradaItemId', 'entradaQtd', 'entradaObs']);
        $this->entradaQtd = 1;
        $this->entradaData = date('Y-m-d');
        $this->showModalEntrada = true;
    }

    public function closeModalEntrada(): void
    {
        $this->showModalEntrada = false;
    }

    public function salvarEntrada(): void
    {
        $this->validate([
            'entradaItemId' => 'required|exists:produtos,id',
            'entradaQtd' => 'required|integer|min:1',
            'entradaData' => 'required|date',
        ]);

        $produto = Produto::find($this->entradaItemId);

        Entrada::create([
            'id_produto' => $this->entradaItemId,
            'quantidade' => $this->entradaQtd,
        ]);

        $produto->quantidade_estoque += $this->entradaQtd;
        $produto->save();

        $this->showModalEntrada = false;
        $this->showToastMessage('Entrada de ' . $this->entradaQtd . ' un de "' . $produto->descricao . '" registrada!', 'success');
    }

    // Saída
    public function openModalSaida(): void
    {
        $this->reset(['saidaItemId', 'saidaQtd', 'saidaMotivo', 'saidaObs']);
        $this->saidaQtd = 1;
        $this->saidaData = date('Y-m-d');
        $this->showModalSaida = true;
    }

    public function closeModalSaida(): void
    {
        $this->showModalSaida = false;
    }

    public function salvarSaida(): void
    {
        $this->validate([
            'saidaItemId' => 'required|exists:produtos,id',
            'saidaQtd' => 'required|integer|min:1',
            'saidaData' => 'required|date',
            'saidaMotivo' => 'required|string',
        ]);

        $produto = Produto::find($this->saidaItemId);

        if ($this->saidaQtd > $produto->quantidade_estoque) {
            $this->showToastMessage('Quantidade maior que o estoque disponível (' . $produto->quantidade_estoque . ' un).', 'danger');
            return;
        }

        Saida::create([
            'id_cliente' => 0,
            'id_produto' => $this->saidaItemId,
            'quantidade' => $this->saidaQtd,
        ]);

        $produto->quantidade_estoque -= $this->saidaQtd;
        $produto->save();

        $this->showModalSaida = false;
        $this->showToastMessage('Saída de ' . $this->saidaQtd . ' un de "' . $produto->descricao . '" registrada!', 'warning');
    }

    // Novo Item
    public function openModalNovoItem(): void
    {
        $this->reset(['novoNome', 'novoCategoria', 'novoLocal', 'novoQtd', 'novoMarca', 'novoValor', 'novoFaixaEtaria']);
        $this->novoQtd = 0;
        $this->novoValor = '0';
        $this->novoFaixaEtaria = '0';
        $this->showModalNovoItem = true;
    }

    public function closeModalNovoItem(): void
    {
        $this->showModalNovoItem = false;
    }

    public function salvarNovoItem(): void
    {
        $this->validate([
            'novoNome' => 'required|string|max:200',
            'novoMarca' => 'required|string|max:50',
            'novoQtd' => 'required|integer|min:0',
            'novoValor' => 'required|numeric|min:0',
            'novoFaixaEtaria' => 'required|string|max:10',
        ]);

        Produto::create([
            'marca' => $this->novoMarca,
            'descricao' => $this->novoNome,
            'valor_unitario' => $this->novoValor,
            'quantidade_estoque' => $this->novoQtd,
            'faixa_etaria_minima' => $this->novoFaixaEtaria,
        ]);

        $this->showModalNovoItem = false;
        $this->showToastMessage('Item "' . $this->novoNome . '" adicionado ao estoque!', 'success');
    }

    // Editar
    public function openModalEditar(int $id): void
    {
        $produto = Produto::findOrFail($id);
        $this->editarId = $produto->id;
        $this->editarNome = $produto->descricao;
        $this->editarMarca = $produto->marca;
        $this->editarQtd = $produto->quantidade_estoque;
        $this->editarValor = (string) $produto->valor_unitario;
        $this->editarFaixaEtaria = $produto->faixa_etaria_minima;
        $this->showModalEditar = true;
    }

    public function closeModalEditar(): void
    {
        $this->showModalEditar = false;
    }

    public function salvarEditar(): void
    {
        $this->validate([
            'editarNome' => 'required|string|max:200',
            'editarMarca' => 'required|string|max:50',
            'editarQtd' => 'required|integer|min:0',
            'editarValor' => 'required|numeric|min:0',
            'editarFaixaEtaria' => 'required|string|max:10',
        ]);

        $produto = Produto::findOrFail($this->editarId);
        $produto->descricao = $this->editarNome;
        $produto->marca = $this->editarMarca;
        $produto->quantidade_estoque = $this->editarQtd;
        $produto->valor_unitario = $this->editarValor;
        $produto->faixa_etaria_minima = $this->editarFaixaEtaria;
        $produto->save();

        $this->showModalEditar = false;
        $this->showToastMessage('Item "' . $this->editarNome . '" atualizado!', 'success');
    }

    // Excluir
    public function openModalExcluir(int $id): void
    {
        $produto = Produto::findOrFail($id);
        $this->excluirId = $produto->id;
        $this->excluirNome = $produto->descricao;
        $this->showModalExcluir = true;
    }

    public function closeModalExcluir(): void
    {
        $this->showModalExcluir = false;
    }

    public function confirmarExcluir(): void
    {
        $produto = Produto::findOrFail($this->excluirId);
        $nome = $produto->descricao;
        $produto->delete();

        $this->showModalExcluir = false;
        $this->showToastMessage('Item "' . $nome . '" excluído!', 'danger');
    }

    // Toast
    private function showToastMessage(string $message, string $type): void
    {
        $this->toastMessage = $message;
        $this->toastType = $type;
        $this->showToast = true;
        $this->dispatch('show-toast');
    }

    public function dismissToast(): void
    {
        $this->showToast = false;
    }
}
