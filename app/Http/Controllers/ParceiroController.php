<?php

namespace App\Http\Controllers;

use App\Models\Parceiro;
use Illuminate\Http\Request;

class ParceiroController extends Controller
{
    public function index()
    {
        $parceiros = Parceiro::all();
        return view('parceiros.index', compact('parceiros'));
    }

    public function create()
    {
        return view('parceiros.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|in:fisica,juridica',
            'documento' => 'required|string|unique:parceiros',
            'email' => 'required|email|unique:parceiros',
            'telefone' => 'nullable|string',
            'endereco' => 'nullable|string'
        ]);

        Parceiro::create($request->all());

        return redirect()->route('parceiros.index')
            ->with('success', 'Parceiro cadastrado com sucesso!');
    }

    public function show(Parceiro $parceiro)
    {
        return view('parceiros.show', compact('parceiro'));
    }

    public function edit(Parceiro $parceiro)
    {
        return view('parceiros.edit', compact('parceiro'));
    }

    public function update(Request $request, Parceiro $parceiro)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'required|in:fisica,juridica',
            'documento' => 'required|string|unique:parceiros,documento,' . $parceiro->id,
            'email' => 'required|email|unique:parceiros,email,' . $parceiro->id,
            'telefone' => 'nullable|string',
            'endereco' => 'nullable|string'
        ]);

        $parceiro->update($request->all());

        return redirect()->route('parceiros.index')
            ->with('success', 'Parceiro atualizado com sucesso!');
    }

    public function destroy(Parceiro $parceiro)
    {
        $parceiro->delete();
        return redirect()->route('parceiros.index')
            ->with('success', 'Parceiro excluído com sucesso!');
    }

    public function buscar(Request $request)
    {
        $documento = $request->get('documento');
        $parceiro = Parceiro::where('documento', $documento)->first();

        if ($parceiro) {
            return redirect()->route('parceiros.show', $parceiro);
        }

        return redirect()->route('parceiros.index')
            ->with('error', 'Parceiro não encontrado!');
    }
}