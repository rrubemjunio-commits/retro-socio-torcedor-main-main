@extends('layouts.app')
@section('titulo', 'Minha conta | Retrô FC')
@section('conteudo')
<section class="conta-pagina">
    <header class="conta-cabecalho">
        <span class="etiqueta">ÁREA DO TORCEDOR</span>
        <h1>Minha conta</h1>
        <p>Seus dados cadastrais e o histórico dos seus ingressos.</p>
    </header>

    @if($usuario->plano)
        <section class="conta-card" aria-labelledby="conta-assinatura-titulo">
            <div class="conta-secao-titulo"><i class="bi bi-card-checklist" aria-hidden="true"></i><h2 id="conta-assinatura-titulo">Minha assinatura</h2></div>
            <dl class="conta-dados">
                <div><dt>Plano</dt><dd>{{ $usuario->plano }}</dd></div>
                <div>
                    <dt>Status</dt>
                    <dd>
                        @if(!$usuario->assinatura_valida_ate)
                            Validade não registrada
                        @elseif($usuario->assinatura_valida_ate->isFuture())
                            Ativa
                        @else
                            Expirada
                        @endif
                    </dd>
                </div>
                <div><dt>Início</dt><dd>{{ $usuario->assinatura_iniciada_em?->format('d/m/Y') ?? 'Não registrado' }}</dd></div>
                <div><dt>Válida até</dt><dd>{{ $usuario->assinatura_valida_ate?->format('d/m/Y') ?? 'Não registrada' }}</dd></div>
            </dl>
        </section>
    @endif

    <section class="conta-card" aria-labelledby="conta-dados-titulo">
        <div class="conta-secao-titulo"><i class="bi bi-person-vcard" aria-hidden="true"></i><h2 id="conta-dados-titulo">Dados pessoais</h2></div>
        <dl class="conta-dados">
            <div><dt>Nome completo</dt><dd>{{ $usuario->name }}</dd></div>
            <div><dt>E-mail</dt><dd>{{ $usuario->email }}</dd></div>
            <div><dt>CPF</dt><dd>{{ $usuario->cpf ? substr($usuario->cpf, 0, 3).'.'.substr($usuario->cpf, 3, 3).'.'.substr($usuario->cpf, 6, 3).'-'.substr($usuario->cpf, 9, 2) : 'Não informado' }}</dd></div>
            <div><dt>Telefone</dt><dd>{{ $usuario->telefone ?: 'Não informado' }}</dd></div>
            <div><dt>Data de nascimento</dt><dd>{{ $usuario->data_nascimento?->format('d/m/Y') ?? 'Não informada' }}</dd></div>
            <div><dt>Plano de sócio</dt><dd>{{ $usuario->plano ?: 'Sem plano ativo' }}</dd></div>
            <div><dt>Status da conta</dt><dd>{{ $usuario->ativo ? 'Ativa' : 'Inativa' }}</dd></div>
            <div><dt>Membro desde</dt><dd>{{ $usuario->created_at?->format('d/m/Y') ?? '—' }}</dd></div>
        </dl>
    </section>

    <section class="conta-card" aria-labelledby="conta-ingressos-titulo">
        <div class="conta-secao-titulo"><i class="bi bi-ticket-perforated" aria-hidden="true"></i><h2 id="conta-ingressos-titulo">Ingressos comprados</h2><span class="conta-contador">{{ $usuario->reservasIngressos->sum('quantidade') }} ingresso(s)</span></div>
        @if($usuario->reservasIngressos->isEmpty())
            <div class="conta-vazio">
                <i class="bi bi-ticket" aria-hidden="true"></i>
                <p>Você ainda não tem ingressos reservados.</p>
                <a class="btn-amarelo" href="{{ route('ingressos.index') }}">Ver próximos jogos</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle conta-tabela">
                    <thead><tr><th>Jogo</th><th>Data e horário</th><th>Estádio</th><th>Tipo</th><th>Qtd.</th><th>Valor total</th></tr></thead>
                    <tbody>
                    @foreach($usuario->reservasIngressos as $reserva)
                        <tr>
                            <td><strong>Retrô FC × {{ $reserva->adversario }}</strong></td>
                            <td>{{ $reserva->data_jogo?->format('d/m/Y') }} às {{ $reserva->horario }}</td>
                            <td>{{ $reserva->estadio }}</td>
                            <td>{{ $reserva->tipo === 'meia' ? 'Meia-entrada' : 'Inteira' }}</td>
                            <td>{{ $reserva->quantidade }}</td>
                            <td><strong>R$ {{ number_format((float) $reserva->valor_total, 2, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <p class="conta-nota">As reservas exibidas são demonstrativas e não representam pagamentos processados.</p>
        @endif
    </section>
</section>
@endsection
