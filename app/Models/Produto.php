<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'produtos';

    protected $primaryKey = 'id_produto';

    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'quantidade',
        'estoque_minimo',
    ];

    protected $casts = [
        'preco' => 'decimal:2',
        'quantidade' => 'integer',
        'estoque_minimo' => 'integer',
    ];

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(Movimentacao::class, 'id_produto', 'id_produto');
    }

    public function estoqueAbaixoMinimo(): bool
    {
        return $this->quantidade < $this->estoque_minimo;
    }
}
