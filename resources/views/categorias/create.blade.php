@extends('layouts.app')
@section('titulo', 'Nova categoria | Retrô FC')
@section('conteudo')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <span class="badge text-bg-primary mb-2">Catálogo da torcida</span>
                        <h1 class="h2 mb-2">Cadastrar categoria</h1>
                        <p class="text-body-secondary mb-0">Use categorias para separar os produtos e benefícios do Retrô FC.</p>
                    </div>

                    <form method="POST" action="{{ route('categorias.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome da categoria <span class="text-danger" aria-hidden="true">*</span></label>
                            <input id="nome" name="nome" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome') }}" maxlength="100" required autocomplete="off" placeholder="Ex.: Camisas, Acessórios, Benefícios" @error('nome') aria-describedby="erro-nome" @enderror>
                            @error('nome')<div class="invalid-feedback" id="erro-nome">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-4">
                            <label for="icone" class="form-label">Ícone <span class="text-body-secondary">(opcional)</span></label>
                            <select id="icone" name="icone" class="form-select @error('icone') is-invalid @enderror" @error('icone') aria-describedby="erro-icone" @enderror>
                                <option value="">Ícone padrão</option>
                                @foreach($icones as $icone)
                                    <option value="{{ $icone['nome'] }}" {{ $icone['selectedAttribute'] }}>{{ $icone['rotulo'] }}</option>
                                @endforeach
                            </select>
                            @error('icone')<div class="invalid-feedback" id="erro-icone">{{ $message }}</div>@enderror
                            <div class="form-text">Escolha um ícone Bootstrap para representar a categoria.</div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-primary" type="submit">Salvar categoria</button>
                            <a class="btn btn-outline-secondary" href="{{ route('categorias.index') }}">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
