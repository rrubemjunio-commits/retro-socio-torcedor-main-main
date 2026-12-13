@extends('layouts.app')
@section('titulo', 'Pagamento | Retrô FC')
@section('conteudo')
<section class="checkout-pagina" aria-labelledby="titulo-checkout">
    <a class="checkout-voltar" href="{{ route('socios.create') }}"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar aos planos</a>
    <header class="checkout-cabecalho">
        <span class="etiqueta">QUASE LÁ, TORCEDOR</span>
        <h1 id="titulo-checkout">Finalize sua assinatura</h1>
        <p>Escolha uma forma de pagamento para o seu plano Retrô FC.</p>
    </header>

    <div class="checkout-grade">
        <form class="checkout-formulario" method="POST" action="{{ route('pagamento.confirmar', ['plano' => $plano]) }}" aria-labelledby="titulo-pagamento">
            @csrf
            <h2 id="titulo-pagamento">Forma de pagamento</h2>
            <div class="checkout-metodos" role="group" aria-label="Selecione a forma de pagamento">
                <label class="checkout-metodo">
                    <input type="radio" name="metodo" value="cartao" checked>
                    <i class="bi bi-credit-card-2-front" aria-hidden="true"></i><span>Cartão</span>
                </label>
                <label class="checkout-metodo">
                    <input type="radio" name="metodo" value="pix">
                    <i class="bi bi-qr-code" aria-hidden="true"></i><span>Pix</span>
                </label>
                <label class="checkout-metodo">
                    <input type="radio" name="metodo" value="boleto">
                    <i class="bi bi-upc" aria-hidden="true"></i><span>Boleto</span>
                </label>
            </div>

            <div class="checkout-detalhes checkout-detalhes-cartao" data-metodo="cartao">
                <div class="checkout-bandeiras" aria-label="Bandeiras de cartão">
                    <span>VISA</span><span>mastercard</span><span>ELO</span>
                </div>
                <label for="numero-cartao">Número do cartão</label>
                <input id="numero-cartao" class="form-control" type="text" inputmode="numeric" placeholder="0000 0000 0000 0000" autocomplete="off">
                <div class="checkout-campos-duplos">
                    <div><label for="nome-cartao">Nome impresso no cartão</label><input id="nome-cartao" class="form-control" type="text" placeholder="Como aparece no cartão" autocomplete="off"></div>
                    <div><label for="validade-cartao">Validade</label><input id="validade-cartao" class="form-control" type="text" placeholder="MM/AA" autocomplete="off"></div>
                </div>
                <div class="checkout-campos-duplos checkout-cvv">
                    <div><label for="cvv-cartao">Código de segurança</label><input id="cvv-cartao" class="form-control" type="text" inputmode="numeric" placeholder="CVV" autocomplete="off"></div>
                    <p><i class="bi bi-lock-fill" aria-hidden="true"></i> Os dados do cartão não são enviados nem armazenados.</p>
                </div>
                <p class="checkout-recorrencia"><i class="bi bi-arrow-repeat" aria-hidden="true"></i> Plano com validade mensal.</p>
            </div>

            <div class="checkout-detalhes checkout-alternativo" data-metodo="pix" hidden>
                <div class="checkout-pix-icone"><i class="bi bi-qr-code" aria-hidden="true"></i></div>
                <h3>Pagamento com Pix</h3>
                <p>O pagamento por Pix estará disponível após a integração com o serviço de pagamentos.</p>
            </div>

            <div class="checkout-detalhes checkout-alternativo" data-metodo="boleto" hidden>
                <div class="checkout-boleto-icone"><i class="bi bi-upc" aria-hidden="true"></i></div>
                <h3>Boleto bancário</h3>
                <p>A emissão de boleto estará disponível após a integração com o serviço de pagamentos.</p>
            </div>

            @if($errors->any())
                <p class="checkout-aviso" role="alert">{{ $errors->first() }}</p>
            @endif
            <button type="submit" class="btn-amarelo checkout-confirmar" id="confirmar-pagamento">Confirmar assinatura</button>
        </form>

        <aside class="checkout-resumo" aria-labelledby="titulo-resumo">
            <span class="checkout-resumo-kicker">SEU PEDIDO</span>
            <h2 id="titulo-resumo">Resumo da assinatura</h2>
            <div class="checkout-plano">
                <span class="checkout-plano-icone"><i class="bi bi-award-fill" aria-hidden="true"></i></span>
                <div><strong>Plano {{ $plano }}</strong><span>Retrô FC Sócio-Torcedor</span></div>
            </div>
            <div class="checkout-resumo-linha"><span>Mensalidade</span><strong>R$ {{ number_format($valor, 2, ',', '.') }}</strong></div>
            <div class="checkout-total"><span>Total mensal</span><strong id="total-mensal">R$ {{ number_format($valor, 2, ',', '.') }}</strong></div>
        </aside>
    </div>
</section>

<script>
(() => {
    const metodos = document.querySelectorAll('input[name="metodo"]');
    const detalhes = document.querySelectorAll('.checkout-detalhes');

    metodos.forEach((metodo) => {
        metodo.addEventListener('change', () => {
            detalhes.forEach((painel) => {
                painel.hidden = painel.dataset.metodo !== metodo.value;
            });
        });
    });
})();
</script>
@endsection
