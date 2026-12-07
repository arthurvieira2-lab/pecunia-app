<p align="center">
  <img src="public/logo.webp" alt="Logo Pecunia" width="140">
</p>

<h1 align="center">Pecunia</h1>

<p align="center">Controle financeiro pessoal de forma simples e visual.</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/SQLite-Banco_de_dados-003B57?logo=sqlite&logoColor=white" alt="SQLite">
</p>

## Sobre o projeto

O **Pecunia** é uma aplicação web de gerenciamento financeiro pessoal que permite registrar ganhos e gastos, acompanhar o saldo mensal e visualizar a evolução das finanças em um painel interativo.

O objetivo é facilitar a organização das movimentações financeiras em um único lugar, com uma interface responsiva, temas claro e escuro e acesso individual por conta de usuário.

## Funcionalidades

- Cadastro de usuários, login e logout.
- Registro, edição e exclusão de entradas e saídas financeiras.
- Dashboard com ganhos, gastos e saldo líquido do mês atual.
- Gráfico interativo da evolução do saldo, com filtros por semana, mês e histórico completo.
- Exibição das seis movimentações mais recentes.
- Atualização de movimentações e filtros do gráfico por requisições assíncronas.
- Interface responsiva com alternância entre tema claro e escuro.
- Validação dos dados no servidor e controle de acesso às movimentações por usuário.

Os valores são apresentados em reais (BRL). Os indicadores do dashboard representam o mês atual, enquanto o gráfico calcula o saldo acumulado a partir de zero dentro do período selecionado.

## Tecnologias utilizadas

| Tecnologia | Finalidade |
| --- | --- |
| PHP 8.2 ou superior (compatível com as dependências) | Linguagem do backend |
| Laravel 12 | Framework web, autenticação, rotas e validação |
| Blade | Templates da interface |
| Eloquent ORM | Persistência e relacionamento dos dados |
| SQLite | Banco de dados padrão |
| HTML, CSS e JavaScript | Interface e interatividade |
| Tailwind CSS 4 | Estilização da interface |
| Chart.js | Gráfico financeiro |
| Vite 7 | Ferramentas de desenvolvimento e compilação de assets |
| Composer e npm | Gerenciamento de dependências |
| Pest | Estrutura de testes automatizados |

## Como executar localmente

### Pré-requisitos

- PHP 8.2 ou superior, com as extensões exigidas pelo Composer e pelo Laravel, incluindo PDO SQLite.
- Composer 2.
- Node.js 20.19+ ou 22.12+ e npm (para o Vite 7).
- Navegador atualizado e conexão com a internet para carregar Chart.js, Tailwind CSS e fontes externas utilizadas pelas views.

### 1. Acesse o projeto

Extraia os arquivos do ZIP em uma pasta chamada `pecunia-app` e abra o terminal nessa pasta. Se você já baixou o código de um repositório, acesse a pasta correspondente.

```bash
cd pecunia-app
composer install
npm install
```

### 2. Configure o ambiente

Caso o arquivo `.env` ainda não exista, crie-o a partir de `.env.example`:

```bash
# Linux / macOS
cp .env.example .env
```

```powershell
# Windows (PowerShell)
Copy-Item .env.example .env
```

Se o `.env` já estiver configurado, preserve-o e ajuste apenas o necessário. Para uma instalação local com SQLite, utilize as seguintes configurações, mantendo as demais variáveis do arquivo:

```dotenv
APP_NAME=Pecunia
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Remova ou comente variáveis de conexão de outros bancos (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD`) caso estejam configuradas para um banco diferente. Com `DB_DATABASE` ausente, o Laravel utiliza `database/database.sqlite`.

Gere uma chave **somente se `APP_KEY` estiver vazia**:

```bash
php artisan key:generate
```

Não substitua a chave de um ambiente existente sem necessidade.

### 3. Prepare o banco de dados

O projeto utiliza migrations para criar as tabelas necessárias. O comando abaixo cria o arquivo SQLite somente se ele ainda não existir, preservando um banco já existente.

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan config:clear
php artisan migrate
```

> Se você estiver utilizando um banco com dados existentes, faça um backup antes de executar migrations. Não utilize `migrate:fresh` caso queira manter os registros.

### 4. Inicie a aplicação

```bash
npm run build
php artisan serve
```

Abra **http://localhost:8000** no navegador. Para começar a utilizar o Pecunia, crie uma conta pela tela de cadastro.

### Modo de desenvolvimento

O projeto também possui um script Composer que inicia o servidor Laravel, o Vite, o listener de filas e o acompanhamento de logs:

```bash
composer run dev
```

Se algum desses processos não for compatível com o seu ambiente, execute `php artisan serve` e `npm run dev` em terminais separados.

## Como utilizar

1. Crie uma conta informando nome, e-mail e senha.
2. Acesse o dashboard e registre um ganho ou gasto, informando título, valor e data.
3. Consulte os indicadores financeiros do mês.
4. Alterne o período do gráfico entre semana, mês e histórico.
5. Edite ou exclua movimentações pela lista recente ou pelos pontos do gráfico.

## Estrutura do projeto

```text
pecunia-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   └── TransactionController.php
│   └── Models/
│       ├── User.php
│       └── Transaction.php
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── logo.webp
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── layouts/
│       └── dashboard.blade.php
├── routes/
│   └── web.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

O backend segue a organização MVC do Laravel. Os controllers recebem e validam as requisições, os models representam os dados e relacionamentos, e as views Blade exibem as informações para o usuário.

## Banco de dados

As principais entidades da aplicação são:

| Tabela | Descrição |
| --- | --- |
| `users` | Dados de cadastro e autenticação dos usuários |
| `transactions` | Movimentações financeiras associadas a um usuário |

Cada usuário pode possuir várias movimentações (relacionamento 1:N). Cada movimentação possui título, valor, tipo (`entrada` ou `saida`) e data. O schema define o valor como `decimal(15,2)` e também contém campos de status e prioridade, que utilizam valores padrão e ainda não são configuráveis nos formulários atuais.

## Rotas principais

| Método | Rota | Descrição | Acesso |
| --- | --- | --- | --- |
| GET | `/` | Redireciona para o dashboard | Público |
| GET | `/login` | Tela de login | Visitante |
| POST | `/login` | Autentica o usuário | Visitante |
| GET | `/register` | Tela de cadastro | Visitante |
| POST | `/register` | Cria uma conta | Visitante |
| GET | `/dashboard` | Painel financeiro | Autenticado |
| POST | `/transactions` | Registra movimentação | Autenticado |
| PUT | `/transactions/{transaction}` | Atualiza movimentação própria | Autenticado |
| DELETE | `/transactions/{transaction}` | Exclui movimentação própria | Autenticado |
| POST | `/logout` | Encerra a sessão | Autenticado |

O dashboard aceita o parâmetro de consulta `periodo=semana`, `periodo=mes` ou `periodo=historico`. Requisições com `Accept: application/json` retornam os dados do gráfico em JSON. As rotas de movimentações também podem retornar respostas JSON. Essas rotas integram a aplicação web e utilizam autenticação de sessão e proteção CSRF; não constituem uma API pública independente.

## Testes

Após instalar as dependências de desenvolvimento, execute:

```bash
php artisan test
```

O `phpunit.xml` configura SQLite em memória para os testes. A versão analisada contém os testes de exemplo do Laravel/Pest, mas ainda não possui uma suíte específica para autenticação e movimentações. O teste de exemplo HTTP espera status 200 na rota `/`, embora a implementação atual redirecione para o dashboard; ele precisa ser adaptado ao fluxo real da aplicação.

## Segurança e publicação

- Não publique o arquivo `.env`, chaves, credenciais, bancos com dados pessoais ou logs de execução.
- Preserve `.env.example` como modelo de configuração, sem segredos reais.
- Não versione `vendor/` ou `node_modules/`; instale as dependências pelos gerenciadores apropriados.
- Em produção, configure `APP_ENV=production`, `APP_DEBUG=false`, HTTPS e permissões adequadas em `storage/` e `bootstrap/cache/`.
- A raiz pública do servidor web deve apontar para `public/`, e não para a raiz do projeto.

O ZIP original inclui um `.env` e um banco SQLite. Revise esses arquivos antes de compartilhar ou publicar o código.

## Licença

O `composer.json` declara a licença MIT, mas o projeto distribuído não inclui um arquivo `LICENSE` próprio. A licença e os créditos específicos da aplicação devem ser confirmados pelos responsáveis antes de sua publicação.

---

**Pecunia — suas finanças, de forma simples e organizada.**
