<?php

namespace App\Livewire;

use App\Models\Produto;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Produtos extends Component
{
    public string $busca = '';

    public string $nome = '';

    public string $descricao = '';

    public string $preco = '';

    public string $quantidade = '';

    public string $estoque_minimo = '';

    public ?int $editandoId = null;

    public bool $mostrarModal = false;

    protected function rules(): array
    {
        return [
            'nome' => 'required|string|max:100',
            'descricao' => 'required|string|max:255',
            'preco' => 'required|numeric|min:0',
            'quantidade' => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
        ];
    }

    protected function messages(): array
    {
        return [
            'nome.required' => 'O nome do produto é obrigatório.',
            'descricao.required' => 'A descrição é obrigatória.',
            'preco.required' => 'O preço é obrigatório.',
            'preco.numeric' => 'O preço deve ser um número.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
            'estoque_minimo.required' => 'O estoque mínimo é obrigatório.',
            'estoque_minimo.integer' => 'O estoque mínimo deve ser um número inteiro.',
        ];
    }

    public function abrirModal()
    {
        $this->resetForm();
        $this->mostrarModal = true;
    }

    public function fecharModal()
    {
        $this->mostrarModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->editandoId = null;
        $this->nome = '';
        $this->descricao = '';
        $this->preco = '';
        $this->quantidade = '';
        $this->estoque_minimo = '';
        $this->resetValidation();
    }

    public function salvar()
    {
        $this->validate();

        if ($this->editandoId) {
            $produto = Produto::findOrFail($this->editandoId);
            $produto->update([
                'nome' => $this->nome,
                'descricao' => $this->descricao,
                'preco' => $this->preco,
                'quantidade' => $this->quantidade,
                'estoque_minimo' => $this->estoque_minimo,
            ]);
            session()->flash('mensagem', 'Produto atualizado com sucesso!');
        } else {
            Produto::create([
                'nome' => $this->nome,
                'descricao' => $this->descricao,
                'preco' => $this->preco,
                'quantidade' => $this->quantidade,
                'estoque_minimo' => $this->estoque_minimo,
            ]);
            session()->flash('mensagem', 'Produto cadastrado com sucesso!');
        }

        $this->fecharModal();
    }

    public function editar(int $id)
    {
        $produto = Produto::findOrFail($id);
        $this->editandoId = $produto->id_produto;
        $this->nome = $produto->nome;
        $this->descricao = $produto->descricao;
        $this->preco = (string) $produto->preco;
        $this->quantidade = (string) $produto->quantidade;
        $this->estoque_minimo = (string) $produto->estoque_minimo;
        $this->mostrarModal = true;
    }

    public function excluir(int $id)
    {
        Produto::findOrFail($id)->delete();
        session()->flash('mensagem', 'Produto excluído com sucesso!');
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
        $produtos = Produto::query()
            ->when($this->busca, function ($query) {
                $query->where('nome', 'like', '%'.$this->busca.'%');
            })
            ->orderBy('nome')
            ->get();

        return view('livewire.produtos', compact('produtos'))->layout('layouts.app');
    }
}
