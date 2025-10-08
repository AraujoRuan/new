@extends('layouts.app')

@section('title', 'Detalhes do Parceiro')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">
                    <i class="fas fa-user"></i> {{ $parceiro->nome }}
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informações Pessoais</h6>
                        <p><strong>Tipo:</strong> 
                            <span class="badge bg-{{ $parceiro->tipo == 'fisica' ? 'info' : 'success' }}">
                                {{ $parceiro->tipo == 'fisica' ? 'Pessoa Física' : 'Pessoa Jurídica' }}
                            </span>
                        </p>
                        <p><strong>Documento:</strong> {{ $parceiro->documento }}</p>
                        <p><strong>E-mail:</strong> {{ $parceiro->email }}</p>
                        <p><strong>Telefone:</strong> {{ $parceiro->telefone ?? 'Não informado' }}</p>
                        <p><strong>Endereço:</strong> {{ $parceiro->endereco ?? 'Não informado' }}</p>
                    </div>
                    
                    <div class="col-md-6">
                        <h6>Pontuação</h6>
                        <div class="text-center mb-4">
                            <div class="display-4 text-warning">
                                {{ number_format($parceiro->saldo_pontos) }}
                            </div>
                            <p class="text-muted">Pontos Disponíveis</p>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('pontos.create') }}?parceiro_id={{ $parceiro->id }}" 
                               class="btn btn-success btn-sm">
                                <i class="fas fa-plus"></i> Adicionar Pontos
                            </a>
                            <a href="{{ route('resgates.create') }}?parceiro_id={{ $parceiro->id }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-gift"></i> Resgatar Prêmio
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Histórico de Pontos -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history"></i> Histórico de Pontos
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Quantidade</th>
                                <th>Origem</th>
                                <th>Pedido</th>
                                <th>Observação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($parceiro->pontos as $ponto)
                            <tr>
                                <td>{{ $ponto->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-success">+{{ $ponto->quantidade }}</span>
                                </td>
                                <td>{{ ucfirst($ponto->origem) }}</td>
                                <td>{{ $ponto->pedido_numero ?? '-' }}</td>
                                <td>{{ $ponto->observacao ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Nenhum ponto registrado</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Histórico de Resgates -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exchange-alt"></i> Histórico de Resgates
                </h5>
            </div>
            <div class="card-body">
                @forelse($parceiro->resgates as $resgate)
                <div class="border-bottom pb-2 mb-2">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong>{{ $resgate->premio->nome }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $resgate->created_at->format('d/m/Y') }}
                            </small>
                        </div>
                        <span class="badge bg-{{ $resgate->status == 'entregue' ? 'success' : 'warning' }}">
                            {{ ucfirst($resgate->status) }}
                        </span>
                    </div>
                    <div class="mt-1">
                        <small class="text-danger">
                            <i class="fas fa-coins"></i> -{{ $resgate->pontos_gastos }} pontos
                        </small>
                    </div>
                </div>
                @empty
                <p class="text-center text-muted">Nenhum resgate realizado</p>
                @endforelse
            </div>
        </div>

        <!-- Ações Rápidas -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cogs"></i> Ações
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('parceiros.edit', $parceiro) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit"></i> Editar Parceiro
                    </a>
                    <form action="{{ route('parceiros.destroy', $parceiro) }}" method="POST" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" 
                                onclick="return confirm('Tem certeza que deseja excluir este parceiro?')">
                            <i class="fas fa-trash"></i> Excluir Parceiro
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection