@extends('layouts.app')

@section('title', 'Novo Resgate')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            <i class="fas fa-shopping-cart"></i> Novo Resgate de Prêmio
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('resgates.store') }}" method="POST" id="resgateForm">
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
                        <label for="premio_id" class="form-label">Prêmio *</label>
                        <select class="form-select @error('premio_id') is-invalid @enderror" 
                                id="premio_id" name="premio_id" required>
                            <option value="">Selecione o prêmio</option>
                            @foreach($premios as $premio)
                            <option value="{{ $premio->id }}" 
                                    data-pontos="{{ $premio->pontos_necessarios }}"
                                    {{ old('premio_id', request('premio_id')) == $premio->id ? 'selected' : '' }}>
                                {{ $premio->nome }} - {{ number_format($premio->pontos_necessarios) }} pontos
                            </option>
                            @endforeach
                        </select>
                        @error('premio_id')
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
                            <h6>Saldo do Parceiro</h6>
                            <div id="saldoParceiro" class="display-6 text-success">0</div>
                            <small class="text-muted">pontos disponíveis</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card bg-light">
                        <div class="card-body text-center">
                            <h6>Custo do Prêmio</h6>
                            <div id="custoPremio" class="display-6 text-warning">0</div>
                            <small class="text-muted">pontos necessários</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resultado -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card" id="resultadoCard" style="display: none;">
                        <div class="card-body text-center">
                            <h5 id="resultadoTitulo"></h5>
                            <p id="resultadoMensagem" class="mb-0"></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label for="observacao" class="form-label">Observações</label>
                        <textarea class="form-control @error('observacao') is-invalid @enderror" 
                                  id="observacao" name="observacao" rows="3">{{ old('observacao') }}</textarea>
                        @error('observacao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('resgates.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary" id="btnResgatar">
                            <i class="fas fa-check"></i> Confirmar Resgate
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal de Confirmação -->
<div class="modal fade" id="confirmacaoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar Resgate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tem certeza que deseja realizar este resgate?</p>
                <div class="alert alert-info">
                    <strong>Parceiro:</strong> <span id="modalParceiro"></span><br>
                    <strong>Prêmio:</strong> <span id="modalPremio"></span><br>
                    <strong>Pontos a serem gastos:</strong> <span id="modalPontos"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmarResgate">Confirmar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const parceiroSelect = document.getElementById('parceiro_id');
    const premioSelect = document.getElementById('premio_id');
    const saldoParceiro = document.getElementById('saldoParceiro');
    const custoPremio = document.getElementById('custoPremio');
    const resultadoCard = document.getElementById('resultadoCard');
    const resultadoTitulo = document.getElementById('resultadoTitulo');
    const resultadoMensagem = document.getElementById('resultadoMensagem');
    const btnResgatar = document.getElementById('btnResgatar');
    const form = document.getElementById('resgateForm');

    function atualizarInformacoes() {
        const parceiroOption = parceiroSelect.options[parceiroSelect.selectedIndex];
        const premioOption = premioSelect.options[premioSelect.selectedIndex];
        
        const saldo = parceiroOption ? parseInt(parceiroOption.getAttribute('data-pontos')) : 0;
        const custo = premioOption ? parseInt(premioOption.getAttribute('data-pontos')) : 0;
        
        saldoParceiro.textContent = saldo.toLocaleString('pt-BR');
        custoPremio.textContent = custo.toLocaleString('pt-BR');
        
        // Validar resgate
        if (parceiroOption && premioOption) {
            if (saldo >= custo) {
                resultadoCard.style.display = 'block';
                resultadoCard.className = 'card bg-success text-white';
                resultadoTitulo.textContent = 'Resgate Disponível!';
                resultadoMensagem.textContent = `O parceiro possui pontos suficientes para resgatar este prêmio. Saldo restante: ${(saldo - custo).toLocaleString('pt-BR')} pontos.`;
                btnResgatar.disabled = false;
            } else {
                resultadoCard.style.display = 'block';
                resultadoCard.className = 'card bg-danger text-white';
                resultadoTitulo.textContent = 'Saldo Insuficiente!';
                resultadoMensagem.textContent = `O parceiro não possui pontos suficientes. Faltam ${(custo - saldo).toLocaleString('pt-BR')} pontos.`;
                btnResgatar.disabled = true;
            }
        } else {
            resultadoCard.style.display = 'none';
            btnResgatar.disabled = true;
        }
    }

    parceiroSelect.addEventListener('change', atualizarInformacoes);
    premioSelect.addEventListener('change', atualizarInformacoes);

    // Modal de confirmação
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const parceiroOption = parceiroSelect.options[parceiroSelect.selectedIndex];
        const premioOption = premioSelect.options[premioSelect.selectedIndex];
        
        document.getElementById('modalParceiro').textContent = parceiroOption.textContent.split(' - ')[0];
        document.getElementById('modalPremio').textContent = premioOption.textContent.split(' - ')[0];
        document.getElementById('modalPontos').textContent = premioOption.getAttribute('data-pontos');
        
        const modal = new bootstrap.Modal(document.getElementById('confirmacaoModal'));
        modal.show();
    });

    document.getElementById('confirmarResgate').addEventListener('click', function() {
        form.submit();
    });

    // Inicializar
    atualizarInformacoes();
});
</script>
@endpush