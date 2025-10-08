<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resgate extends Model
{
    use HasFactory;

    protected $fillable = [
        'parceiro_id',
        'premio_id',
        'pontos_gastos',
        'status',
        'observacao'
    ];

    public function parceiro()
    {
        return $this->belongsTo(Parceiro::class);
    }

    public function premio()
    {
        return $this->belongsTo(Premio::class);
    }
}