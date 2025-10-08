<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ponto extends Model
{
    use HasFactory;

    protected $fillable = [
        'parceiro_id',
        'quantidade',
        'origem',
        'pedido_numero',
        'observacao'
    ];

    public function parceiro()
    {
        return $this->belongsTo(Parceiro::class);
    }
}