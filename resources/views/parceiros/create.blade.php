@extends('layouts.app')

@section('title', 'Cadastrar Parceiro')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            <i class="fas fa-user-plus"></i> Cadastrar Novo Parceiro
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('parceiros.store') }}" method="POST" id="parceiroForm">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome Completo / Razão Social *</label>
                        <input type="text" class="form-control @error('nome') is-invalid @enderror" 
                               id="nome" name="nome" value="{{ old('nome') }}" required>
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
                            <option value="fisica" {{ old('tipo') == 'fisica' ? 'selected' : '' }}>Pessoa Física</option>
                            <option value="juridica" {{ old('tipo') == 'juridica' ? 'selected' : '' }}>Pessoa Jurídica</option>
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
                        <label for="documento" class="form-label" id="labelDocumento">CPF *</label>
                        <input type="text" class="form-control @error('documento') is-invalid @enderror" 
                               id="documento" name="documento" value="{{ old('documento') }}" 
                               placeholder="000.000.000-00" required>
                        @error('documento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mail *</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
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
                               id="telefone" name="telefone" value="{{ old('telefone') }}"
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
                               id="endereco" name="endereco" value="{{ old('endereco') }}"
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
                            <i class="fas fa-save"></i> Cadastrar Parceiro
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
    const tipoSelect = document.getElementById('tipo');
    const documentoInput = document.getElementById('documento');
    const labelDocumento = document.getElementById('labelDocumento');

    function formatarDocumento() {
        const valor = documentoInput.value.replace(/\D/g, '');
        
        if (tipoSelect.value === 'fisica') {
            // Formatar CPF
            if (valor.length <= 11) {
                documentoInput.value = valor.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4');
            }
        } else {
            // Formatar CNPJ
            if (valor.length <= 14) {
                documentoInput.value = valor.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, '$1.$2.$3/$4-$5');
            }
        }
    }

    function atualizarCampoDocumento() {
        if (tipoSelect.value === 'fisica') {
            labelDocumento.textContent = 'CPF *';
            documentoInput.placeholder = '000.000.000-00';
        } else if (tipoSelect.value === 'juridica') {
            labelDocumento.textContent = 'CNPJ *';
            documentoInput.placeholder = '00.000.000/0000-00';
        } else {
            labelDocumento.textContent = 'Documento *';
            documentoInput.placeholder = '';
        }
        
        // Limpar e reaplicar formatação
        documentoInput.value = documentoInput.value.replace(/\D/g, '');
        formatarDocumento();
    }

    tipoSelect.addEventListener('change', atualizarCampoDocumento);
    documentoInput.addEventListener('input', formatarDocumento);

    // Formatar telefone
    const telefoneInput = document.getElementById('telefone');
    telefoneInput.addEventListener('input', function() {
        let valor = this.value.replace(/\D/g, '');
        
        if (valor.length <= 11) {
            valor = valor.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        }
        
        this.value = valor;
    });

    // Validação do formulário
    document.getElementById('parceiroForm').addEventListener('submit', function(e) {
        let valid = true;
        
        // Validar documento baseado no tipo
        const documento = documentoInput.value.replace(/\D/g, '');
        if (tipoSelect.value === 'fisica' && documento.length !== 11) {
            alert('CPF deve ter 11 dígitos');
            valid = false;
        } else if (tipoSelect.value === 'juridica' && documento.length !== 14) {
            alert('CNPJ deve ter 14 dígitos');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
        }
    });

    // Inicializar formatação
    atualizarCampoDocumento();
});
</script>
@endpush