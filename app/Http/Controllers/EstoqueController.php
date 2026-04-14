<?php

namespace App\Http\Controllers;

use App\Models\Movimentacao;
use App\Models\Produto;
use Illuminate\Http\Request;

class EstoqueController extends Controller
{
    public function index()
    {
        $produtos = Produto::orderBy('nome')->get();

        return view('estoque.index', compact('produtos'));
    }

    public function registrarMovimentacao(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'tipo' => 'required|in:entrada,saida',
            'quantidade' => 'required|integer|min:1',
            'data' => 'required|date',
        ], [
            'produto_id.required' => 'Selecione um produto.',
            'produto_id.exists' => 'Produto não encontrado.',
            'tipo.required' => 'Selecione o tipo de movimentação.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.min' => 'A quantidade deve ser pelo menos 1.',
            'data.required' => 'A data é obrigatória.',
        ]);

        $produto = Produto::findOrFail($request->produto_id);

        if ($request->tipo === 'saida' && $produto->quantidade_estoque < $request->quantidade) {
            return back()->withErrors([
                'quantidade' => 'Estoque insuficiente! Disponível: ' . $produto->quantidade_estoque,
            ])->withInput();
        }

        Movimentacao::create([
            'produto_id' => $request->produto_id,
            'tipo' => $request->tipo,
            'quantidade' => $request->quantidade,
            'data' => $request->data,
        ]);

        if ($request->tipo === 'entrada') {
            $produto->quantidade_estoque += $request->quantidade;
        } else {
            $produto->quantidade_estoque -= $request->quantidade;
        }
        $produto->save();

        $mensagem = 'Movimentação registrada com sucesso!';

        if ($produto->estoqueBaixo()) {
            $mensagem .= ' ⚠️ Atenção: O estoque de "' . $produto->nome . '" está abaixo do mínimo!';
        }

        return redirect()->route('estoque.index')->with('success', $mensagem);
    }
}
