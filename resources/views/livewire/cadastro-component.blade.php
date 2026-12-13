<section class="cadastro-pagina" aria-labelledby="titulo-cadastro">
    <a class="link-bloco cadastro-voltar" href="{{ route('home') }}">
    <i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar ao início
    </a>

    <header class="cadastro-cabecalho">
        <span class="etiqueta">A FAMÍLIA RETRÔ CRESCE COM VOCÊ</span>
        <h1 id="titulo-cadastro">Vem ser sócio-torcedor</h1>
        <p>Seu apoio fortalece o clube. Preencha seus dados para fazer parte da família Retrô.</p>
        <div class="cadastro-etapas" aria-label="Etapas do cadastro">
            <span class="cadastro-etapa cadastro-etapa-ativa"><b>1</b> Seus dados</span>
        </div>
    </header>

    <div class="cadastro-layout">
        <section class="formulario cadastro-formulario" aria-labelledby="titulo-formulario-cadastro">
            <div class="cadastro-formulario-topo">
                <span class="cadastro-icone-secao" aria-hidden="true"><i class="bi bi-person-vcard"></i></span>
                <div>
                    <h2 id="titulo-formulario-cadastro">Seus dados</h2>
                    <p>Os campos com <span aria-hidden="true">*</span> são obrigatórios.</p>
                </div>
            </div>

            <form wire:submit="cadastrar">
                <div class="cadastro-campos">
                    <div class="cadastro-campo cadastro-campo-largo">
                        <label for="nome" class="form-label">Nome completo <span aria-hidden="true">*</span></label>
                        <input id="nome" name="nome" class="form-control @error('nome') is-invalid @enderror" wire:model="nome" required maxlength="120" autocomplete="name" placeholder="Como está no seu documento" aria-invalid="{{ $errors->has('nome') ? 'true' : 'false' }}" @error('nome') aria-describedby="erro-nome" @enderror>
                        @error('nome')<div class="invalid-feedback d-block" id="erro-nome" role="alert">{{ $message }}</div>@enderror
                    </div>
                    <div class="cadastro-campo">
                        <label for="cpf" class="form-label">CPF <span aria-hidden="true">*</span></label>
                        <input id="cpf" name="cpf" class="form-control @error('cpf') is-invalid @enderror" wire:model="cpf" required maxlength="14" inputmode="numeric" autocomplete="off" placeholder="000.000.000-00" aria-describedby="ajuda-cpf erro-cpf-cliente @error('cpf') erro-cpf @enderror" aria-invalid="{{ $errors->has('cpf') ? 'true' : 'false' }}">
                        <small id="ajuda-cpf">Digite os 11 números, com ou sem pontos e traço.</small>
                        <small id="erro-cpf-cliente" class="text-danger" role="alert" hidden>Informe um CPF válido.</small>
                        @error('cpf')<div class="invalid-feedback d-block" id="erro-cpf" role="alert">{{ $message }}</div>@enderror
                    </div>
                    <div class="cadastro-campo">
                        <label for="telefone" class="form-label">Celular / telefone <span aria-hidden="true">*</span></label>
                        <input id="telefone" type="tel" name="telefone" class="form-control @error('telefone') is-invalid @enderror" wire:model="telefone" required maxlength="20" autocomplete="tel" placeholder="(00) 00000-0000" aria-invalid="{{ $errors->has('telefone') ? 'true' : 'false' }}" @error('telefone') aria-describedby="erro-telefone" @enderror>
                        @error('telefone')<div class="invalid-feedback d-block" id="erro-telefone" role="alert">{{ $message }}</div>@enderror
                    </div>
                    <div class="cadastro-campo">
                        <label for="email" class="form-label">E-mail <span aria-hidden="true">*</span></label>
                        <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" wire:model="email" required maxlength="150" autocomplete="email" placeholder="voce@email.com" aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" @error('email') aria-describedby="erro-email" @enderror>
                        @error('email')<div class="invalid-feedback d-block" id="erro-email" role="alert">{{ $message }}</div>@enderror
                        <small>Usado para acessar sua conta.</small>
                    </div>
                    <div class="cadastro-campo">
                        <label for="data_nascimento" class="form-label">Data de nascimento <span aria-hidden="true">*</span></label>
                        <input id="data_nascimento" type="text" name="data_nascimento" class="form-control @error('data_nascimento') is-invalid @enderror" wire:model="data_nascimento" required maxlength="10" inputmode="numeric" autocomplete="bday" placeholder="dd/mm/aaaa" aria-describedby="ajuda-data-nascimento @error('data_nascimento') erro-data-nascimento @enderror" aria-invalid="{{ $errors->has('data_nascimento') ? 'true' : 'false' }}">
                        <small id="ajuda-data-nascimento">Use o formato dia/mês/ano.</small>
                        @error('data_nascimento')<div class="invalid-feedback d-block" id="erro-data-nascimento" role="alert">{{ $message }}</div>@enderror
                    </div>
                    <div class="cadastro-campo">
                        <label for="password" class="form-label">Senha <span aria-hidden="true">*</span></label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" wire:model="password" required minlength="8" autocomplete="new-password" placeholder="Crie uma senha" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" @error('password') aria-describedby="erro-password" @enderror>
                        @error('password')<div class="invalid-feedback d-block" id="erro-password" role="alert">{{ $message }}</div>@enderror
                        <small>Use pelo menos 8 caracteres.</small>
                    </div>
                    <div class="cadastro-campo">
                        <label for="password_confirmation" class="form-label">Confirmar senha <span aria-hidden="true">*</span></label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control @error('password') is-invalid @enderror" wire:model="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Digite a senha novamente" aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}">
                    </div>
                </div>

                <div class="cadastro-rodape-form">
                    <p><i class="bi bi-shield-check" aria-hidden="true"></i> Seus dados são usados para este cadastro de sócio.</p>
                    <button class="btn-amarelo cadastro-enviar" type="submit" wire:loading.attr="disabled" wire:target="cadastrar">
                        <span wire:loading.remove wire:target="cadastrar">FINALIZAR CADASTRO <i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                        <span wire:loading wire:target="cadastrar">ENVIANDO...</span>
                    </button>
                </div>
            </form>
            <p class="cadastro-login-link">Já é cadastrado? <a href="{{ route('login') }}">Faça o login aqui</a></p>
        </section>
    </div>
</section>

@script
<script>
    const cpfInput = document.getElementById('cpf');
    const cpfError = document.getElementById('erro-cpf-cliente');

    function cpfValido(valor) {
        const cpf = valor.replace(/[.-]/g, '');

        if (!/^\d{11}$/.test(cpf) || /^(\d)\1{10}$/.test(cpf)) {
            return false;
        }

        const calcularDigito = (digitos, pesoInicial) => {
            const soma = [...digitos].reduce(
                (total, digito, indice) => total + Number(digito) * (pesoInicial - indice),
                0
            );
            const resto = soma % 11;

            return resto < 2 ? 0 : 11 - resto;
        };

        return Number(cpf[9]) === calcularDigito(cpf.slice(0, 9), 10)
            && Number(cpf[10]) === calcularDigito(cpf.slice(0, 10), 11);
    }

    function validarCpf() {
        const valor = cpfInput.value.trim();
        const formatoValido = /^\d{11}$/.test(valor)
            || /^\d{3}\.\d{3}\.\d{3}-\d{2}$/.test(valor);
        const invalido = valor !== '' && (!formatoValido || !cpfValido(valor));

        cpfInput.setCustomValidity(invalido ? 'Informe um CPF válido.' : '');
        cpfInput.setAttribute('aria-invalid', invalido ? 'true' : 'false');
        cpfError.hidden = !invalido;
    }

    cpfInput.addEventListener('input', validarCpf);
    validarCpf();
</script>
@endscript
