<?php

namespace Database\Seeders;

use App\Models\Movimentacao;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuários
        User::create([
            'name' => 'Gabriel',
            'email' => 'gabriel@email.com',
            'password' => bcrypt('123'),
        ]);

        User::create([
            'name' => 'Joao',
            'email' => 'joao@email.com',
            'password' => bcrypt('123'),
        ]);

        User::create([
            'name' => 'Maria',
            'email' => 'maria@email.com',
            'password' => bcrypt('123'),
        ]);

        // Produtos
        $tenis = Produto::create([
            'nome' => 'Tenis',
            'descricao' => 'Tenis esportivo',
            'preco' => 200.00,
            'quantidade' => 10,
            'estoque_minimo' => 3,
        ]);

        $camisa = Produto::create([
            'nome' => 'Camisa',
            'descricao' => 'Camisa preta',
            'preco' => 50.00,
            'quantidade' => 20,
            'estoque_minimo' => 5,
        ]);

        $calca = Produto::create([
            'nome' => 'Calça',
            'descricao' => 'Calça jeans',
            'preco' => 120.00,
            'quantidade' => 15,
            'estoque_minimo' => 4,
        ]);

        // Movimentações
        Movimentacao::create([
            'tipo' => 'entrada',
            'quantidade' => 5,
            'data' => '2026-01-01',
            'id_produto' => $tenis->id_produto,
        ]);

        Movimentacao::create([
            'tipo' => 'saida',
            'quantidade' => 2,
            'data' => '2026-01-02',
            'id_produto' => $camisa->id_produto,
        ]);

        Movimentacao::create([
            'tipo' => 'entrada',
            'quantidade' => 3,
            'data' => '2026-01-03',
            'id_produto' => $calca->id_produto,
        ]);
    }
}
