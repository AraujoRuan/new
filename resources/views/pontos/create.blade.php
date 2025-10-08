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
        <form action="{{ route('pontos.store') }}" method="POST" id="pontoForm">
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
                                    data-pontos="{{ $parceiro->saldo_pontos }}"
                                    {{ old('parceiro_id', request('parceiro_id')) == $parceiro->id ? 'selected' : '' }}>
                                {{ $parceiro->nome }} ({{ $parceiro->documento }}) - 
                                {{ number_format($parceiro->saldo_pontos) }} pontos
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
                               min="1" step="1" required>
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
                        </select>
                        @error('origem')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="pedido_numero" class="form-label">Número do Pedido</label>
                        <input type="text" class="form-control @error('pedido_numero') is-invalid @enderror" 
                               id="pedido_numero" name="pedido_numero" value="{{ old('pedido_numero') }}"
                               placeholder="Ex: PED-2024-001">
                        @error('pedido_numero')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label for="observacao" class="form-label">Observação</label>
                        <textarea class="form-control @error('observacao') is-invalid @enderror" 
                                  id="observacao" name="observacao" rows="3" 
                                  placeholder="Detalhes sobre a origem dos pontos...">{{ old('observacao') }}</textarea>
                        @error('observacao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Informações em Tempo Real -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h6>Saldo Atual do Parceiro</h6>
                            <div id="saldoAtual" class="display-6 text-success">0</div>
                            <small class="text-muted">pontos disponíveis</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h6>Novo Saldo</h6>
                            <div id="novoSaldo" class="display-6 text-primary">0</div>
                            <small class="text-muted">após este lançamento</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('pontos.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Lançar Pontos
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
    const parceiroSelect = document.getElementById('parceiro_id');
    const quantidadeInput = document.getElementById('quantidade');
    const saldoAtual = document.getElementById('saldoAtual');
    const novoSaldo = document.getElementById('novoSaldo');

    function atualizarSaldos() {
        const parceiroOption = parceiroSelect.options[parceiroSelect.selectedIndex];
        const quantidade = parseInt(quantidadeInput.value) || 0;
        
        if (parceiroOption) {
            const saldo = parseInt(parceiroOption.getAttribute('data-pontos'));
            saldoAtual.textContent = saldo.toLocaleString('pt-BR');
            novoSaldo.textContent = (saldo + quantidade).toLocaleString('pt-BR');
            
            // Colorir baseado no valor
            if (quantidade > 0) {
                novoSaldo.className = 'display-6 text-success';
            } else {
                novoSaldo.className = 'display-6 text-primary';
            }
        } else {
            saldoAtual.textContent = '0';
            novoSaldo.textContent = '0';
        }
    }

    parceiroSelect.addEventListener('change', atualizarSaldos);
    quantidadeInput.addEventListener('input', atualizarSaldos);

    // Formatação automática do pedido
    const pedidoInput = document.getElementById('pedido_numero');
    pedidoInput.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
    });

    // Inicializar
    atualizarSaldos();
});
</script>
@endpush