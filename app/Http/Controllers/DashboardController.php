<?php

namespace App\Http\Controllers;

use App\Models\Parceiro;
use App\Models\Premio;
use App\Models\Resgate;
use App\Models\Ponto;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Verificar se o usuário está autenticado
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $totalParceiros = Parceiro::count();
        $totalPremios = Premio::count();
        $totalResgates = Resgate::count();
        $totalPontosDistribuidos = Ponto::sum('quantidade');

        $resgatesRecentes = Resgate::with(['parceiro', 'premio'])
            ->latest()
            ->take(5)
            ->get();

        $premiosPopulares = Premio::withCount('resgates')
            ->orderBy('resgates_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalParceiros',
            'totalPremios',
            'totalResgates',
            'totalPontosDistribuidos',
            'resgatesRecentes',
            'premiosPopulares'
        ));
    }
}