<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimentacao extends Model
{
    use HasFactory;

    protected $table = 'movimentacoes';

    protected $primaryKey = 'id_movimentacao';

    protected $fillable = [
        'tipo',
        'quantidade',
        'data',
        'id_produto',
    ];

    protected $casts = [
        'data' => 'date',
        'quantidade' => 'integer',
    ];

    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }
}
