@extends('layouts.app')

@section('title', 'Prêmios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-gift"></i> Catálogo de Prêmios</h2>
    <a href="{{ route('premios.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Novo Prêmio
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Pontos Necessários</th>
                        <th>Status</th>
                        <th>Resgates</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($premios as $premio)
                    <tr>
                        <td>
                            @if($premio->imagem)
                                <img src="{{ asset('storage/' . $premio->imagem) }}" alt="{{ $premio->nome }}" 
                                     class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" 
                                     style="width: 60px; height: 60px;">
                                    <i class="fas fa-gift text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $premio->nome }}</strong>
                            <br>
                            <small class="text-muted">{{ Str::limit($premio->descricao, 50) }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $premio->categoria }}</span>
                        </td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                {{ number_format($premio->pontos_necessarios) }} pontos
                            </span>
                        </td>
                        <td>
                            @if($premio->disponivel)
                                <span class="badge bg-success">Disponível</span>
                            @else
                                <span class="badge bg-danger">Indisponível</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $premio->resgates_count }} resgates</span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('premios.edit', $premio) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('premios.destroy', $premio) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Tem certeza que deseja excluir este prêmio?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Catálogo em Cards -->
<div class="row mt-4">
    <div class="col-12">
        <h4 class="mb-3">Visualização em Catálogo</h4>
    </div>
    @foreach($premios as $premio)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            @if($premio->imagem)
            <img src="{{ asset('storage/' . $premio->imagem) }}" class="card-img-top" 
                 alt="{{ $premio->nome }}" style="height: 200px; object-fit: cover;">
            @else
            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                 style="height: 200px;">
                <i class="fas fa-gift fa-3x text-muted"></i>
            </div>
            @endif
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $premio->nome }}</h5>
                <p class="card-text flex-grow-1">{{ $premio->descricao }}</p>
                <div class="mt-auto">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-secondary">{{ $premio->categoria }}</span>
                        <span class="badge bg-warning text-dark">
                            {{ number_format($premio->pontos_necessarios) }} pts
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        @if($premio->disponivel)
                            <span class="badge bg-success">Disponível</span>
                        @else
                            <span class="badge bg-danger">Indisponível</span>
                        @endif
                        <small class="text-muted">{{ $premio->resgates_count }} resgates</small>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="btn-group w-100">
                    <a href="{{ route('premios.edit', $premio) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('resgates.create') }}?premio_id={{ $premio->id }}" 
                       class="btn btn-outline-success btn-sm">
                        <i class="fas fa-shopping-cart"></i> Resgatar
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection