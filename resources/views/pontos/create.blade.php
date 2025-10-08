@extends('layouts.app')

@section('title', 'Lançar Pontos')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            <i class="fas fa-coins"></i> Lançar Pontos para Parceiro
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('pontos.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="parceiro_id" class="form-label">Parceiro *</label>
                        <select class="form-select @error('parceiro_id') is-invalid @enderror" 
                                id="parceiro_id" name="parceiro_id" required>
                            <option value="">Selecione o parceiro</option>
                            @foreach($parceiros as $parceiro)
                            <option value="{{ $parceiro->id }}" 
                                    {{ old('parceiro_id', request('parceiro_id')) == $parceiro->id ? 'selected' : '' }}>
                                {{ $parceiro->nome }} ({{ $parceiro->documento }})
                            </option>
                            @endforeach
                        </select>
                        @error('parceiro_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="quantidade" class="form-label">Quantidade de Pontos *</label>
                        <input type="number" class="form-control @error('quantidade') is-invalid @enderror" 
                               id="quantidade" name="quantidade" value="{{ old('quantidade') }}" 
                               min="1" required>
                        @error('quantidade')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="origem" class="form-label">Origem dos Pontos *</label>
                        <select class="form-select @error('origem') is-invalid @enderror" 
                                id="origem" name="origem" required>
                            <option value="">Selecione a origem</option>
                            <option value="venda" {{ old('origem') == 'venda' ? 'selected' : '' }}>Venda</option>
                            <option value="bonus" {{ old('origem') == 'bonus' ? 'selected' : '' }}>Bônus</option>
                            <option value="ajuste" {{ old('origem') == 'ajuste' ? 'selected' : '' }}>Ajuste</option>
                            <option value="outros" {{ old('origem') == 'outros' ? 'selected' : '' }}>Outros</option>
                        </select