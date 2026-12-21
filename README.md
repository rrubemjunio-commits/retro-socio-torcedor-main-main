Retrô FC - Sócio-Torcedor

Projeto desenvolvido por: Rubem, Matheus e Júlio César.

Sistema desenvolvido em Laravel para cadastro e consulta de sócios-torcedores do Retrô FC, com um catálogo complementar de produtos e benefícios para a torcida.

Funcionalidades

Rubem

- Página inicial do programa de sócio-torcedor.
- Cadastro de sócios com nome, CPF, telefone, e-mail e data de nascimento.
- Formulário de cadastro reativo com validação utilizando Livewire 3.
- Listagem dos sócios cadastrados.
- Cadastro e listagem de categorias.
- Cadastro e catálogo de produtos e benefícios, com descrição, valor, imagem, destaque e disponibilidade.
- Relacionamento entre empresas, categorias e produtos.

Matheus

- Agendamento de ingressos.
- Visualização dos ingressos diretamente pelo painel de controle (Dashboard).

Júlio César

Estrutura do banco de dados

As migrations do Laravel criam as seguintes tabelas principais:

- empresas: dados cadastrais, contato, endereço e configuração visual da empresa.
- users: usuários do sistema, com vínculo opcional a uma empresa, papel e status.
- socios: informações dos sócios-torcedores e plano escolhido.
- categorias: nome e ícone da categoria, com vínculo opcional a uma empresa.
- produtos: categoria, empresa, nome, descrição, valor, imagem, destaque e disponibilidade.

As tabelas "categorias" e "produtos" utilizam exclusão lógica ("deleted_at"). Os vínculos com empresa e categoria seguem as chaves estrangeiras definidas nas migrations.

Tecnologias utilizadas

- PHP 8.2+
- Laravel 12
- Livewire 3
- Blade
- Bootstrap 5
- CSS
- MySQL / SQLite
- JavaScript

Como executar o projeto

1. Instalar as dependências

composer install
npm install

2. Configurar o ambiente

Crie o arquivo de ambiente:

cp .env.example .env

Gere a chave da aplicação:

php artisan key:generate

3. Configurar o banco de dados

Configure no arquivo ".env" os dados do banco de dados que será utilizado.

O exemplo de configuração utiliza MySQL:

DB_CONNECTION=mysql

4. Executar as migrations

Para criar as tabelas do banco de dados, execute:

php artisan migrate

5. Iniciar o projeto

Execute o servidor Laravel:

php artisan serve

Em outro terminal, inicie o ambiente de desenvolvimento do frontend:

npm run dev

Acesse o projeto pelo navegador:

http://127.0.0.1:8000

Rotas principais

Rota| Descrição
"/"| Página inicial.
"/cadastro"| Página com informações dos planos.
"/cadastro/novo"| Formulário de cadastro do sócio.
"/socios"| Relação de sócios cadastrados.
"/produtos"| Catálogo de produtos e benefícios disponíveis.
"/produtos/cadastro"| Formulário de cadastro de produto ou benefício.
"/categorias"| Relação de categorias.
"/categorias/cadastro"| Formulário de cadastro de categoria.

Observações

As telas de cadastro de produtos e categorias seguem a estrutura acadêmica do projeto de referência.

O controle de acesso administrativo e autenticação não foi acrescentado, para preservar o escopo e o funcionamento que o projeto original já possuía.

Sobre o arquivo sistema.db

O arquivo "sistema.db", que acompanha os arquivos de referência, contém somente uma tabela legada chamada "usuarios". Ele não é o banco utilizado pelo cadastro atual.

Neste workspace, o arquivo ".env" está configurado para utilizar SQLite em "database/database.sqlite", e os cadastros são gravados na tabela "users" desse arquivo.

Para consultar esses registros no HeidiSQL, abra uma sessão SQLite apontando para o caminho absoluto "database/database.sqlite" dentro do projeto e selecione a tabela "users".