<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Premio extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
        'pontos_necessarios',
        'categoria',
        'disponivel',
        'imagem'
    ];

    public function resgates()
    {
        return $this->hasMany(Resgate::class);
    }
}