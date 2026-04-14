<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CadastroRoupa extends Model
{
    protected $table = 'cadastro_roupa';

    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'quantidade_estoque',
        'estoque_minimo'
    ];
}