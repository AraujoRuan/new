<?php

namespace App\Http\Controllers;

use App\Models\Ponto;
use App\Models\Parceiro;
use Illuminate\Http\Request;

class PontoController extends Controller
{
    public function index()
    {
        $pontos = Ponto::with('parceiro')->latest()->get();
        return view('pontos.index', compact('pontos'));
    }

    public function create()
    {
        $parceiros = Parceiro::all();
        return view('pontos.create', compact('parceiros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'parceiro_id' => 'required|exists:parceiros,id',
            'quantidade' => 'required|integer',
            'origem' => 'required|string',
            'pedido_numero' => 'nullable|string',
            'observacao' => 'nullable|string'
        ]);

        Ponto::create($request->all());

        return redirect()->route('pontos.index')
            ->with('success', 'Pontos lançados com sucesso!');
    }

    public function destroy(Ponto $ponto)
    {
        $ponto->delete();
        return redirect()->route('pontos.index')
            ->with('success', 'Lançamento de pontos excluído com sucesso!');
    }
}