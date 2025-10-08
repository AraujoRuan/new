@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalParceiros }}</h4>
                        <p>Parceiros</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalPremios }}</h4>
                        <p>Prêmios</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-gift fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalResgates }}</h4>
                        <p>Resgates</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exchange-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ number_format($totalPontosDistribuidos) }}</h4>
                        <p>Pontos Distribuídos</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-coins fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-history"></i> Resgates Recentes
                </h5>
            </div>
            <div class="card-body">
                @foreach($resgatesRecentes as $resgate)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <strong>{{ $resgate->parceiro->nome }}</strong>
                        <br>
                        <small class="text-muted">{{ $resgate->premio->nome }}</small>
                    </div>
                    <span class="badge bg-{{ $resgate->status == 'entregue' ? 'success' : 'warning' }}">
                        {{ ucfirst($resgate->status) }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-trophy"></i> Prêmios Mais Populares
                </h5>
            </div>
            <div class="card-body">
                @foreach($premiosPopulares as $premio)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <strong>{{ $premio->nome }}</strong>
                        <br>
                        <small class="text-muted">{{ $premio->pontos_necessarios }} pontos</small>
                    </div>
                    <span class="badge bg-primary">{{ $premio->resgates_count }} resgates</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection