@extends('layouts.app')

@section('title', 'Editar Parceiro')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            <i class="fas fa-edit"></i> Editar Parceiro: {{ $parceiro->nome }}
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('parceiros.update', $parceiro) }}" method="POST" id="parceiroForm">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome Completo / Razão Social *</label>
                        <input type="text" class="form-control @error('nome') is-invalid @enderror" 
                               id="nome" name="nome" value="{{ old('nome', $parceiro->nome) }}" required>
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo de Parceiro *</label>
                        <select class="form-select @error('tipo') is-invalid @enderror" 
                                id="tipo" name="tipo" required>
                            <option value="">Selecione o tipo</option>
                            <option value="fisica" {{ old('tipo', $parceiro->tipo) == 'fisica' ? 'selected' : '' }}>Pessoa Física</option>
                            <option value="juridica" {{ old('tipo', $parceiro->tipo) == 'juridica' ? 'selected' : '' }}>Pessoa Jurídica</option>
                        </select>
                        @error('tipo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="documento" class="form-label" id="labelDocumento">
                            {{ $parceiro->tipo == 'fisica' ? 'CPF' : 'CNPJ' }} *
                        </label>
                        <input type="text" class="form-control @error('documento') is-invalid @enderror" 
                               id="documento" name="documento" value="{{ old('documento', $parceiro->documento) }}" 
                               required readonly>
                        <small class="text-muted">Documento não pode ser alterado</small>
                        @error('documento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email', $parceiro->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control @error('telefone') is-invalid @enderror" 
                               id="telefone" name="telefone" value="{{ old('telefone', $parceiro->telefone) }}"
                               placeholder="(11) 99999-9999">
                        @error('telefone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="endereco" class="form-label">Endereço</label>
                        <input type="text" class="form-control @error('endereco') is-invalid @enderror" 
                               id="endereco" name="endereco" value="{{ old('endereco', $parceiro->endereco) }}"
                               placeholder="Rua, número, bairro, cidade">
                        @error('endereco')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('parceiros.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Atualizar Parceiro
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Formatar telefone
    const telefoneInput = document.getElementById('telefone');
    telefoneInput.addEventListener('input', function() {
        let valor = this.value.replace(/\D/g, '');
        
        if (valor.length <= 11) {
            valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        }
        
        this.value = valor;
    });
});
</script>
@endpush