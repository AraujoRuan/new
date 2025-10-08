@extends('layouts.app')

@section('title', 'Pontos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-coins"></i> Histórico de Pontos</h2>
    <a href="{{ route('pontos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Lançar Pontos
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <form action="{{ route('pontos.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" 
                           placeholder="Buscar por parceiro..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
            <div class="col-md-6">
                <form action="{{ route('pontos.index') }}" method="GET">
                    <select name="origem" class="form-select" onchange="this.form.submit()">
                        <option value="">Todas as origens</option>
                        <option value="venda" {{ request('origem') == 'venda' ? 'selected' : '' }}>Venda</option>
                        <option value="bonus" {{ request('origem') == 'bonus' ? 'selected' : '' }}>Bônus</option>
                        <option value="ajuste" {{ request('origem') == 'ajuste' ? 'selected' : '' }}>Ajuste</option>
                        <option value="outros" {{ request('origem') == 'outros' ? 'selected' : '' }}>Outros</option>
                    </select>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        @if($pontos->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Parceiro</th>
                        <th>Quantidade</th>
                        <th>Origem</th>
                        <th>Pedido</th>
                        <th>Observação</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pontos as $ponto)
                    <tr>
                        <td>{{ $ponto->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <strong>{{ $ponto->parceiro->nome }}</strong>
                            <br>
                            <small class="text-muted">{{ $ponto->parceiro->documento }}</small>
                        </td>
                        <td>
                            <span class="badge bg-success fs-6">
                                +{{ number_format($ponto->quantidade) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $ponto->origem == 'venda' ? 'primary' : ($ponto->origem == 'bonus' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($ponto->origem) }}
                            </span>
                        </td>
                        <td>
                            @if($ponto->pedido_numero)
                                <code>{{ $ponto->pedido_numero }}</code>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $ponto->observacao ?? '-' }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-info" data-bs-toggle="modal" 
                                        data-bs-target="#detalhesPonto{{ $ponto->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form action="{{ route('pontos.destroy', $ponto) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Tem certeza que deseja excluir este lançamento?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Modal de Detalhes -->
                    <div class="modal fade" id="detalhesPonto{{ $ponto->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detalhes do Lançamento</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6>Informações do Parceiro</h6>
                                            <p><strong>Nome:</strong> {{ $ponto->parceiro->nome }}</p>
                                            <p><strong>Documento:</strong> {{ $ponto->parceiro->documento }}</p>
                                            <p><strong>E-mail:</strong> {{ $ponto->parceiro->email }}</p>
                                            <p><strong>Saldo Atual:</strong> 
                                                <span class="badge bg-warning text-dark">
                                                    {{ number_format($ponto->parceiro->saldo_pontos) }} pontos
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>Detalhes do Lançamento</h6>
                                            <p><strong>Quantidade:</strong> 
                                                <span class="badge bg-success">+{{ number_format($ponto->quantidade) }}</span>
                                            </p>
                                            <p><strong>Origem:</strong> 
                                                <span class="badge bg-primary">{{ ucfirst($ponto->origem) }}</span>
                                            </p>
                                            <p><strong>Pedido:</strong> {{ $ponto->pedido_numero ?? 'Não informado' }}</p>
                                            <p><strong>Data:</strong> {{ $ponto->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                    @if($ponto->observacao)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <h6>Observações</h6>
                                            <p class="bg-light p-3 rounded">{{ $ponto->observacao }}</p>
                                        </div>
                                    </div>
                                    @endif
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

        <!-- Paginação -->
        @if($pontos->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted">
                Mostrando {{ $pontos->firstItem() }} a {{ $pontos->lastItem() }} de {{ $pontos->total() }} registros
            </div>
            {{ $pontos->links() }}
        </div>
        @endif
        @else
        <div class="text-center py-4">
            <i class="fas fa-coins fa-3x text-muted mb-3"></i>
            <h5>Nenhum lançamento de pontos encontrado</h5>
            <p class="text-muted">Comece lançando pontos para os parceiros.</p>
            <a href="{{ route('pontos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Lançar Pontos
            </a>
        </div>
        @endif
    </div>
</div>

<!-- Estatísticas Simples -->
@if(isset($totalPontos) && $pontos->count() > 0)
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ number_format($totalPontos) }}</h4>
                        <p>Total de Pontos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-coins fa-2x"></i>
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
                        <h4>{{ number_format($pontosHoje ?? 0) }}</h4>
                        <p>Pontos Hoje</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-day fa-2x"></i>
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
                        <h4>{{ number_format($pontosMes ?? 0) }}</h4>
                        <p>Pontos Este Mês</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalLancamentos ?? 0 }}</h4>
                        <p>Lançamentos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-list fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection