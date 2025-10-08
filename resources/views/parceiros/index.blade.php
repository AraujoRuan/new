@extends('layouts.app')

@section('title', 'Parceiros')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-users"></i> Parceiros Cadastrados</h2>
    <a href="{{ route('parceiros.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Novo Parceiro
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col-md-6">
                <form action="{{ route('parceiros.buscar') }}" method="GET" class="d-flex">
                    <input type="text" name="documento" class="form-control me-2" placeholder="Buscar por CPF/CNPJ">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Documento</th>
                        <th>E-mail</th>
                        <th>Saldo de Pontos</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parceiros as $parceiro)
                    <tr>
                        <td>{{ $parceiro->nome }}</td>
                        <td>
                            <span class="badge bg-{{ $parceiro->tipo == 'fisica' ? 'info' : 'success' }}">
                                {{ $parceiro->tipo == 'fisica' ? 'Pessoa Física' : 'Pessoa Jurídica' }}
                            </span>
                        </td>
                        <td>{{ $parceiro->documento }}</td>
                        <td>{{ $parceiro->email }}</td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                {{ number_format($parceiro->saldo_pontos) }} pontos
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('parceiros.show', $parceiro) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('parceiros.edit', $parceiro) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('parceiros.destroy', $parceiro) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection