@extends('layouts.app')

@section('title', 'Editar Prêmio')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">
            <i class="fas fa-edit"></i> Editar Prêmio: {{ $premio->nome }}
        </h4>
    </div>
    <div class="card-body">
        <form action="{{ route('premios.update', $premio) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome do Prêmio *</label>
                        <input type="text" class="form-control @error('nome') is-invalid @enderror" 
                               id="nome" name="nome" value="{{ old('nome', $premio->nome) }}" required>
                        @error('nome')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="categoria" class="form-label">Categoria *</label>
                        <select class="form-select @error('categoria') is-invalid @enderror" 
                                id="categoria" name="categoria" required>
                            <option value="">Selecione a categoria</option>
                            <option value="Eletrodomésticos" {{ old('categoria', $premio->categoria) == 'Eletrodomésticos' ? 'selected' : '' }}>Eletrodomésticos</option>
                            <option value="Tecnologia" {{ old('categoria', $premio->categoria) == 'Tecnologia' ? 'selected' : '' }}>Tecnologia</option>
                            <option value="Experiências" {{ old('categoria', $premio->categoria) == 'Experiências' ? 'selected' : '' }}>Experiências</option>
                            <option value="Viagens" {{ old('categoria', $premio->categoria) == 'Viagens' ? 'selected' : '' }}>Viagens</option>
                            <option value="Gourmet" {{ old('categoria', $premio->categoria) == 'Gourmet' ? 'selected' : '' }}>Gourmet</option>
                            <option value="Outros" {{ old('categoria', $premio->categoria) == 'Outros' ? 'selected' : '' }}>Outros</option>
                        </select>
                        @error('categoria')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição *</label>
                        <textarea class="form-control @error('descricao') is-invalid @enderror" 
                                  id="descricao" name="descricao" rows="3" required>{{ old('descricao', $premio->descricao) }}</textarea>
                        @error('descricao')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="pontos_necessarios" class="form-label">Pontos Necessários *</label>
                        <input type="number" class="form-control @error('pontos_necessarios') is-invalid @enderror" 
                               id="pontos_necessarios" name="pontos_necessarios" 
                               value="{{ old('pontos_necessarios', $premio->pontos_necessarios) }}" min="1" required>
                        @error('pontos_necessarios')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="imagem" class="form-label">Imagem do Prêmio</label>
                        
                        @if($premio->imagem)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $premio->imagem) }}" alt="{{ $premio->nome }}" 
                                 class="img-thumbnail" style="max-height: 100px;">
                            <br>
                            <small class="text-muted">Imagem atual</small>
                        </div>
                        @endif
                        
                        <input type="file" class="form-control @error('imagem') is-invalid @enderror" 
                               id="imagem" name="imagem" accept="image/*">
                        <div class="form-text">Deixe em branco para manter a imagem atual</div>
                        @error('imagem')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="disponivel" name="disponivel" value="1" 
                               {{ old('disponivel', $premio->disponivel) ? 'checked' : '' }}>
                        <label class="form-check-label" for="disponivel">
                            Prêmio disponível para resgate
                        </label>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('premios.index') }}" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Atualizar Prêmio
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection