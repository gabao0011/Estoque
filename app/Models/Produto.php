<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'marca',
        'descricao',
        'valor_unitario',
        'quantidade_estoque',
        'estoque_minimo',
        'faixa_etaria_minima',
    ];

    public function movimentacoes()
    {
        return $this->hasMany(Movimentacao::class);
    }

    public function estoqueBaixo(): bool
    {
        return $this->quantidade_estoque <= $this->estoque_minimo;
    }
}
