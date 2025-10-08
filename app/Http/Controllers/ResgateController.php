<?php

namespace App\Http\Controllers;

use App\Models\Resgate;
use App\Models\Parceiro;
use App\Models\Premio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ResgateController extends Controller
{
    public function index()
    {
        $resgates = Resgate::with(['parceiro', 'premio'])->latest()->get();
        return view('resgates.index', compact('resgates'));
    }

    public function create()
    {
        $parceiros = Parceiro::all();
        $premios = Premio::where('disponivel', true)->get();
        return view('resgates.create', compact('parceiros', 'premios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'parceiro_id' => 'required|exists:parceiros,id',
            'premio_id' => 'required|exists:premios,id',
            'observacao' => 'nullable|string'
        ]);

        $parceiro = Parceiro::find($request->parceiro_id);
        $premio = Premio::find($request->premio_id);

        if ($parceiro->saldo_pontos < $premio->pontos_necessarios) {
            return redirect()->back()
                ->with('error', 'Saldo de pontos insuficiente para resgatar este prêmio!');
        }

        $resgate = Resgate::create([
            'parceiro_id' => $request->parceiro_id,
            'premio_id' => $request->premio_id,
            'pontos_gastos' => $premio->pontos_necessarios,
            'observacao' => $request->observacao
        ]);

        // Enviar e-mail de notificação
        $this->enviarNotificacaoResgate($resgate);

        return redirect()->route('resgates.index')
            ->with('success', 'Resgate realizado com sucesso! Notificação enviada.');
    }

    public function updateStatus(Request $request, Resgate $resgate)
    {
        $request->validate([
            'status' => 'required|in:pendente,processando,entregue,cancelado'
        ]);

        $resgate->update(['status' => $request->status]);

        return redirect()->route('resgates.index')
            ->with('success', 'Status do resgate atualizado com sucesso!');
    }

    private function enviarNotificacaoResgate(Resgate $resgate)
    {
        // Implementar envio de e-mail
        // Exemplo básico:
        $dados = [
            'parceiro' => $resgate->parceiro,
            'premio' => $resgate->premio,
            'resgate' => $resgate
        ];

        Mail::send('emails.notificacao_resgate', $dados, function($message) {
            $message->to('loja@exemplo.com')
                    ->subject('Novo Resgate de Prêmio - Sistema de Pontos');
        });
    }
}