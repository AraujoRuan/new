<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parceiro extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'tipo',
        'documento',
        'email',
        'telefone',
        'endereco'
    ];

    public function pontos()
{
    return $this->hasMany(Ponto::class);
}

public function resgates()
{
    return $this->hasMany(Resgate::class);
}

public function getSaldoPontosAttribute()
{
    $totalPontos = $this->pontos()->sum('quantidade');
    $pontosGastos = $this->resgates()->sum('pontos_gastos');
    return $totalPontos - $pontosGastos;
}

// Novo método para estatísticas
public function scopeWithPontos($query)
{
    return $query->withSum('pontos', 'quantidade')
                ->withCount(['pontos', 'resgates']);
}
}