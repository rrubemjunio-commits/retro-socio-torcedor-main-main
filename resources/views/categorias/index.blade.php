@extends('layouts.app')
@section('titulo', 'Categorias | Retrô FC')
@section('conteudo')
<div class="container py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge text-bg-primary mb-2">Catálogo da torcida</span>
            <h1 class="h2 mb-1">Categorias</h1>
            <p class="text-body-secondary mb-0">Explore os produtos e benefícios oferecidos à torcida.</p>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('produtos.index') }}">Ver catálogo</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Ícone</th><th scope="col">Nome</th><th scope="col" class="text-end">Produtos vinculados</th></tr>
                </thead>
                <tbody>
                    @forelse($categorias as $categoria)
                        <tr>
                            <td><i class="bi bi-{{ $categoria->iconeBootstrap() }} fs-5" aria-hidden="true"></i></td>
                            <td>{{ $categoria->nome }}</td>
                            <td class="text-end">{{ $categoria->produtos_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-body-secondary py-4">Nenhuma categoria cadastrada ainda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
