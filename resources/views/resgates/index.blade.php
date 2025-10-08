@extends('layouts.app')

@section('title', 'Resgates')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-exchange-alt"></i> Histórico de Resgates</h2>
    <a href="{{ route('resgates.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Novo Resgate
    </a>
</div>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link {{ !request('status') ? 'active' : '' }}" 
                   href="{{ route('resgates.index') }}">Todos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'pendente' ? 'active' : '' }}" 
                   href="{{ route('resgates.index', ['status' => 'pendente']) }}">Pendentes</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'processando' ? 'active' : '' }}" 
                   href="{{ route('resgates.index', ['status' => 'processando']) }}">Processando</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'entregue' ? 'active' : '' }}" 
                   href="{{ route('resgates.index', ['status' => 'entregue']) }}">Entregues</a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Parceiro</th>
                        <th>Prêmio</th>
                        <th>Pontos Gastos</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($resgates as $resgate)
                    <tr>
                        <td>{{ $resgate->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>{{ $resgate->parceiro->nome }}</strong>
                            <br>
                            <small class="text-muted">{{ $resgate->parceiro->documento }}</small>
                        </td>
                        <td>
                            <strong>{{ $resgate->premio->nome }}</strong>
                            <br>
                            <small class="text-muted">{{ $resgate->premio->categoria }}</small>
                        </td>
                        <td>
                            <span class="badge bg-danger">
                                -{{ number_format($resgate->pontos_gastos) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $resgate->status == 'entregue' ? 'success' : ($resgate->status == 'cancelado' ? 'danger' : 'warning') }}">
                                {{ ucfirst($resgate->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <!-- Form para atualizar status -->
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" 
                                            data-bs-toggle="dropdown">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <form action="{{ route('resgates.updateStatus', $resgate) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="pendente">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-clock"></i> Marcar como Pendente
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('resgates.updateStatus', $resgate) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="processando">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-sync"></i> Marcar como Processando
                                                </button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('resgates.updateStatus', $resgate) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="entregue">
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-check"></i> Marcar como Entregue
                                                </button>
                                            </form>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('resgates.updateStatus', $resgate) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="status" value="cancelado">
                                                <button type="submit" class="dropdown-item text-danger" 
                                                        onclick="return confirm('Tem certeza que deseja cancelar este resgate?')">
                                                    <i class="fas fa-times"></i> Cancelar Resgate
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                                
                                <!-- Botão para ver detalhes -->
                                <button type="button" class="btn btn-info" data-bs-toggle="modal" 
                                        data-bs-target="#detalhesResgate{{ $resgate->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal de Detalhes -->
                    <div class="modal fade" id="detalhesResgate{{ $resgate->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detalhes do Resgate</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Informações do Parceiro</h6>
                                            <p><strong>Nome:</strong> {{ $resgate->parceiro->nome }}</p>
                                            <p><strong>Documento:</strong> {{ $resgate->parceiro->documento }}</p>
                                            <p><strong>E-mail:</strong> {{ $resgate->parceiro->email }}</p>
                                            <p><strong>Telefone:</strong> {{ $resgate->parceiro->telefone ?? 'Não informado' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Informações do Prêmio</h6>
                                            <p><strong>Prêmio:</strong> {{ $resgate->premio->nome }}</p>
                                            <p><strong>Categoria:</strong> {{ $resgate->premio->categoria }}</p>
                                            <p><strong>Pontos Gastos:</strong> {{ number_format($resgate->pontos_gastos) }}</p>
                                            <p><strong>Status:</strong> 
                                                <span class="badge bg-{{ $resgate->status == 'entregue' ? 'success' : ($resgate->status == 'cancelado' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($resgate->status) }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    @if($resgate->observacao)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <h6>Observações</h6>
                                            <p>{{ $resgate->observacao }}</p>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <h6>Datas</h6>
                                            <p><strong>Solicitado em:</strong> {{ $resgate->created_at->format('d/m/Y H:i') }}</p>
                                            <p><strong>Atualizado em:</strong> {{ $resgate->updated_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Estatísticas -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $resgates->where('status', 'pendente')->count() }}</h4>
                        <p>Pendentes</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $resgates->where('status', 'processando')->count() }}</h4>
                        <p>Processando</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-sync fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $resgates->where('status', 'entregue')->count() }}</h4>
                        <p>Entregues</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $resgates->where('status', 'cancelado')->count() }}</h4>
                        <p>Cancelados</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-times fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection