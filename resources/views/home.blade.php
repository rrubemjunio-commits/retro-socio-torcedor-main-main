@extends('layouts.app')
@section('titulo', 'Retrô FC - Página inicial')
@section('conteudo')
<div class="home-page">
    <section class="home-hero" aria-labelledby="titulo-home">
        <div class="home-hero-copy">
            <span class="home-kicker"><i class="bi bi-stars" aria-hidden="true"></i> AZUL E AMARELO NO CORAÇÃO</span>
            <h1 id="titulo-home">O Retrô é feito<br><strong>por quem vive essa paixão.</strong></h1>
            <p>Da arquibancada ao campo, cada pessoa faz parte da história do clube. Venha viver o Retrô de perto e fortalecer essa família.</p>
            <div class="home-hero-actions">
                @auth
                    @if(auth()->user()->plano)
                        <a class="home-button-primary" href="{{ route('conta.show') }}">
                            Minha assinatura <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    @else
                        <a class="home-button-primary" href="{{ route('socios.create') }}">
                            <span class="visually-hidden">Quero ser sócio. </span>Faça parte da torcida <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    @endif
                @else
                    <a class="home-button-primary" href="{{ route('socios.create') }}">
                        <span class="visually-hidden">Quero ser sócio. </span>Faça parte da torcida <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                @endauth
                <a class="home-button-secondary" href="{{ route('produtos.index') }}">Ver benefícios</a>
            </div>
        </div>
    </section>

    <section class="home-story" aria-labelledby="titulo-historia">
        <div class="home-section-heading">
            <div>
                <span class="home-section-kicker">DENTRO E FORA DE CAMPO</span>
                <h2 id="titulo-historia">Uma paixão que se vive junto</h2>
                <p>A força do Retrô aparece na torcida e no trabalho de cada dia.</p>
            </div>
        </div>
        <div class="row g-3 g-md-4 home-story-grid">
            <article class="col-12 col-md-6 col-lg-4">
                <div class="home-story-card h-100">
                <img src="{{ asset('images/torcida.jpg') }}" alt="Torcedores do Retrô reunidos nas arquibancadas em azul e amarelo" loading="lazy">
                <div class="home-story-copy">
                    <span>NA ARQUIBANCADA</span>
                    <h3>As cores que aproximam a torcida</h3>
                    <p>Camisas, bandeiras e vozes diferentes se encontram para apoiar o Retrô. É essa energia que transforma cada partida em um momento de união.</p>
                </div>
                </div>
            </article>
            <article class="col-12 col-md-6 col-lg-4">
                <div class="home-story-card h-100">
                <img src="{{ asset('images/estadio.jpg') }}" alt="Campo de futebol e estrutura de treinamento do Retrô" loading="lazy">
                <div class="home-story-copy">
                    <span>NO CAMPO</span>
                    <h3>O trabalho também faz parte da paixão</h3>
                    <p>É no campo, entre preparação e dedicação, que se constrói o caminho para representar o clube com orgulho a cada oportunidade.</p>
                </div>
                </div>
            </article>
            <article class="col-12 col-md-6 col-lg-4">
                <div class="home-story-card h-100">
                <img src="{{ asset('images/torcida2.jpg') }}" alt="Torcedores do Retrô segurando uma grande bandeira azul e amarela" loading="lazy">
                <div class="home-story-copy">
                    <span>UMA SÓ TORCIDA</span>
                    <h3>Uma bandeira que representa todos</h3>
                    <p>Na arquibancada, a bandeira azul e amarela reúne quem acredita no clube e acompanha cada novo capítulo da sua trajetória.</p>
                </div>
                </div>
            </article>
        </div>

        <article class="home-founder-card">
            <div class="home-founder-copy">
                <span>O FUNDADOR</span>
                <h3>Laércio Guerra e a criação do Retrô Futebol Clube</h3>
                <p>Fundado em 15 de fevereiro de 2016, em Camaragibe, o Retrô Futebol Clube do Brasil nasceu do sonho de Laércio Guerra de aproximar crianças e adolescentes de baixa renda do esporte. Desde o início, o futebol foi pensado como ferramenta de desenvolvimento social, físico e psicológico, além de caminho para formar atletas e cidadãos.</p>
                <p>O projeto começou com foco na formação de jovens e na construção de uma estrutura capaz de apoiar o desenvolvimento dentro e fora de campo. Com o trabalho nas categorias de base, o Retrô passou a participar das competições oficiais do futebol pernambucano e, em 2019, iniciou sua trajetória profissional.</p>
                <p>Com sede em Camaragibe, na Região Metropolitana do Recife, o clube cresceu mantendo a ligação com Pernambuco e a proposta de unir formação, organização e competitividade. A história construída desde 2016 reflete a visão de Laércio Guerra: fazer do futebol uma oportunidade de desenvolvimento e representar o estado em novos desafios.</p>
            </div>
            <img src="{{ asset('images/laercio2.jpg') }}" alt="Laércio Guerra, fundador do Retrô Futebol Clube" loading="lazy">
        </article>
    </section>

</div>
@endsection
