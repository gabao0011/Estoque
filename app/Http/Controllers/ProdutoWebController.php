<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoWebController extends Controller
{
    public function index(Request $request)
    {
        $query = Produto::query();

        if ($request->filled('busca')) {
            $query->where('nome', 'like', '%' . $request->busca . '%');
        }

        $produtos = $query->orderBy('nome')->get();

        return view('produtos.index', compact('produtos'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'valor_unitario' => 'required|numeric|gt:0',
            'quantidade_estoque' => 'required|integer|min:0',
            'estoque_minimo' => 'nullable|integer|min:0',
        ], [
            'nome.required' => 'O nome do produto é obrigatório.',
            'valor_unitario.required' => 'O preço é obrigatório.',
            'valor_unitario.gt' => 'O preço deve ser maior que 0.',
            'quantidade_estoque.required' => 'O estoque é obrigatório.',
            'quantidade_estoque.min' => 'O estoque deve ser maior ou igual a 0.',
        ]);

        Produto::create([
            'nome' => $request->nome,
            'marca' => $request->marca ?? '',
            'descricao' => $request->descricao ?? '',
            'valor_unitario' => $request->valor_unitario,
            'quantidade_estoque' => $request->quantidade_estoque,
            'estoque_minimo' => $request->estoque_minimo ?? 5,
            'faixa_etaria_minima' => $request->faixa_etaria_minima ?? '0',
        ]);

        return redirect()->route('produtos.index')->with('success', 'Produto cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $produto = Produto::findOrFail($id);
        return view('produtos.edit', compact('produto'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'valor_unitario' => 'required|numeric|gt:0',
            'quantidade_estoque' => 'required|integer|min:0',
            'estoque_minimo' => 'nullable|integer|min:0',
        ], [
            'nome.required' => 'O nome do produto é obrigatório.',
            'valor_unitario.required' => 'O preço é obrigatório.',
            'valor_unitario.gt' => 'O preço deve ser maior que 0.',
            'quantidade_estoque.required' => 'O estoque é obrigatório.',
            'quantidade_estoque.min' => 'O estoque deve ser maior ou igual a 0.',
        ]);

        $produto = Produto::findOrFail($id);
        $produto->update([
            'nome' => $request->nome,
            'marca' => $request->marca ?? $produto->marca,
            'descricao' => $request->descricao ?? $produto->descricao,
            'valor_unitario' => $request->valor_unitario,
            'quantidade_estoque' => $request->quantidade_estoque,
            'estoque_minimo' => $request->estoque_minimo ?? $produto->estoque_minimo,
        ]);

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();

        return redirect()->route('produtos.index')->with('success', 'Produto excluído com sucesso!');
    }
}
