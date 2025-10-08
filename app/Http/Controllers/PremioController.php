<?php

namespace App\Http\Controllers;

use App\Models\Premio;
use Illuminate\Http\Request;

class PremioController extends Controller
{
    public function index()
    {
        $premios = Premio::all();
        return view('premios.index', compact('premios'));
    }

    public function create()
    {
        return view('premios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'pontos_necessarios' => 'required|integer|min:1',
            'categoria' => 'required|string',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('imagem')) {
            $imagePath = $request->file('imagem')->store('premios', 'public');
            $data['imagem'] = $imagePath;
        }

        Premio::create($data);

        return redirect()->route('premios.index')
            ->with('success', 'Prêmio cadastrado com sucesso!');
    }

    public function edit(Premio $premio)
    {
        return view('premios.edit', compact('premio'));
    }

    public function update(Request $request, Premio $premio)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'required|string',
            'pontos_necessarios' => 'required|integer|min:1',
            'categoria' => 'required|string',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('imagem')) {
            $imagePath = $request->file('imagem')->store('premios', 'public');
            $data['imagem'] = $imagePath;
        }

        $premio->update($data);

        return redirect()->route('premios.index')
            ->with('success', 'Prêmio atualizado com sucesso!');
    }

    public function destroy(Premio $premio)
    {
        $premio->delete();
        return redirect()->route('premios.index')
            ->with('success', 'Prêmio excluído com sucesso!');
    }
}