<?php

namespace App\Livewire;

use App\Models\Movimentacao;
use App\Models\Produto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class GestaoEstoque extends Component
{
    public string $id_produto = '';

    public string $tipo = 'entrada';

    public string $quantidade = '';

    public string $data = '';

    public string $alerta = '';

    public string $sucesso = '';

    protected function rules(): array
    {
        return [
            'id_produto' => 'required|exists:produtos,id_produto',
            'tipo' => 'required|in:entrada,saida',
            'quantidade' => 'required|integer|min:1',
            'data' => 'required|date',
        ];
    }

    protected function messages(): array
    {
        return [
            'id_produto.required' => 'Selecione um produto.',
            'id_produto.exists' => 'Produto não encontrado.',
            'tipo.required' => 'Selecione o tipo de movimentação.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
            'quantidade.min' => 'A quantidade deve ser no mínimo 1.',
            'data.required' => 'A data é obrigatória.',
            'data.date' => 'Digite uma data válida.',
        ];
    }

    public function mount()
    {
        $this->data = date('Y-m-d');
    }

    public function registrar()
    {
        $this->validate();
        $this->alerta = '';
        $this->sucesso = '';

        $produto = Produto::findOrFail($this->id_produto);
        $qtd = (int) $this->quantidade;

        if ($this->tipo === 'saida') {
            if ($qtd > $produto->quantidade) {
                $this->alerta = 'Quantidade de saída maior que o estoque disponível!';

                return;
            }
        }

        DB::transaction(function () use ($produto, $qtd) {
            if ($this->tipo === 'saida') {
                $produto->quantidade -= $qtd;
            } else {
                $produto->quantidade += $qtd;
            }

            $produto->save();

            Movimentacao::create([
                'tipo' => $this->tipo,
                'quantidade' => $qtd,
                'data' => $this->data,
                'id_produto' => $produto->id_produto,
            ]);
        });

        $produto->refresh();

        if ($produto->estoqueAbaixoMinimo()) {
            $this->alerta = 'Estoque abaixo do mínimo!';
        }

        $this->sucesso = 'Movimentação registrada com sucesso!';
        $this->quantidade = '';
    }

    public function logout()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('login');
    }

    public function render()
    {
        $produtos = Produto::orderBy('nome')->get();
        $movimentacoes = Movimentacao::with('produto')
            ->orderBy('data', 'desc')
            ->limit(20)
            ->get();

        return view('livewire.gestao-estoque', compact('produtos', 'movimentacoes'))
            ->layout('layouts.app');
    }
}
