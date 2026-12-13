<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Retrô FC - Sócio-Torcedor')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/retro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/produtos.css') }}">
    @livewireStyles
</head>
<body>
<header class="topo">
    <a class="marca" href="{{ route('home') }}">
        <img src="{{ asset('images/retro-futebol-clube-2023-logo-png_seeklogo-466412-removebg-preview.png') }}" alt="" class="marca-escudo">
        <span class="marca-nome">Retrô FC <span> | Sócio-Torcedor</span></span>
    </a>
</header>
<nav class="barra">
    <button class="hamburguer" type="button" data-bs-toggle="collapse" data-bs-target="#menu-principal" aria-expanded="false" aria-controls="menu-principal" aria-label="Abrir ou fechar menu principal"><i class="bi bi-list" aria-hidden="true"></i></button>
    <div class="links-topo">
        @guest
            <a href="{{ route('socios.form') }}">Cadastro</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('socios.index') }}">Painel de controle</a>
            @endif
            <a href="{{ route('produtos.index') }}">Produtos e benefícios</a>
        @endauth
        @auth
            <div class="dropdown conta-menu">
                <button class="conta-gatilho dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Abrir menu da conta de {{ auth()->user()->name }}">
                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                    <span class="usuario-logado">{{ auth()->user()->name }}</span>
                    @if(auth()->user()->plano)
                        <span class="selo-vip" title="Sócio VIP"><i class="bi bi-patch-check-fill" aria-hidden="true"></i> VIP</span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end conta-dropdown">
                    <a class="dropdown-item" href="{{ route('conta.show') }}"><i class="bi bi-person-vcard" aria-hidden="true"></i> Minha conta</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item conta-sair" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Sair</button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>
<div class="estrutura @yield('classe-pagina')">
    <aside class="menu collapse collapse-horizontal" id="menu-principal">
        <a href="{{ route('home') }}"><i class="bi bi-grid-1x2-fill" aria-hidden="true"></i> Painel Principal</a>
        <a href="{{ route('ingressos.index') }}"><i class="bi bi-ticket-perforated" aria-hidden="true"></i> Ingressos</a>
        @auth
            @if(auth()->user()->plano)
                <a href="{{ route('conta.show') }}"><i class="bi bi-card-checklist" aria-hidden="true"></i> Minha assinatura</a>
            @else
                <a href="{{ route('socios.create') }}"><i class="bi bi-person-plus-fill" aria-hidden="true"></i> Quero ser sócio</a>
            @endif
        @else
            <a href="{{ route('socios.create') }}"><i class="bi bi-person-plus-fill" aria-hidden="true"></i> Quero ser sócio</a>
        @endauth
        @auth
            @if(auth()->user()->isAdmin())
                <a href="{{ route('socios.index') }}"><i class="bi bi-speedometer2" aria-hidden="true"></i> Painel de controle</a>
            @endif
            <a href="{{ route('produtos.index') }}"><i class="bi bi-trophy-fill" aria-hidden="true"></i> Produtos e benefícios</a>
        @endauth
    </aside>
    <main class="conteudo">
        <div class="alert alert-success {{ $successMessageClass }}">{{ session('sucesso') }}</div>
        @yield('conteudo')
    </main>
</div>
<footer class="footer-retro mt-auto">
    <div class="container py-3">
        <div class="row g-4 align-items-start">
            <div class="col-12 col-md-4">
                <strong class="footer-retro-titulo">Retrô FC</strong>
                <p class="mb-0">Juntos somos mais fortes.</p>
            </div>
            <div class="col-12 col-md-4">
                <strong class="footer-retro-titulo"><i class="bi bi-geo-alt-fill me-2" aria-hidden="true"></i>Localização</strong>
                <address class="mb-0">Camaragibe - Pernambuco, Brasil</address>
            </div>
            <div class="col-12 col-md-4">
                <strong class="footer-retro-titulo"><i class="bi bi-envelope-fill me-2" aria-hidden="true"></i>Contato</strong>
                <a href="mailto:contato@retrofc.com.br">contato@retrofc.com.br</a>
            </div>
        </div>
        <div class="footer-retro-copy mt-4 pt-3">
            &copy; {{ date('Y') }} Retrô FC. Todos os direitos reservados.
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@livewireScripts
</body>
</html>
