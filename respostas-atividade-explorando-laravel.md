# Instituto Federal do Ceará

**Campus Boa Viagem**

**Disciplina:** Programação Web I

**Professor:** Renato William

**Aluno:** Gabriel Uaren

**Atividade:** Explorando o projeto Laravel


---

## Bloco A

### A1

Quando eu digito `/produtos` no navegador, o pedido bate primeiro no `public/index.php`, que liga o Laravel e lê o `routes/web.php`. Lá a rota manda pro `ProdutoController`, que pega os dados e chama a view `resources/views/produtos/index.blade.php`. Essa view puxa o layout base `resources/views/layouts/app.blade.php`, encaixa o menu do `resources/views/partials/menu.blade.php` e o Laravel devolve o HTML pronto pro navegador.

### A2

O `public/index.php` carrega o autoloader do Composer (`vendor/autoload.php`) e inicializa a aplicação em `bootstrap/app.php`. No Laravel a URL `/produtos` não vira um arquivo `produtos.php` solto na pasta porque tudo passa por uma entrada única e o roteador escolhe qual rota ou controller responde àquele caminho.

### A3

Acessando `/barraca/2`, o pedido cai direto na closure dentro do `routes/web.php`, sem passar por controller separado nem por view Blade, e devolve o HTML direto da função. Isso foge do padrão do Laravel porque mistura regra e HTML dentro do arquivo de rotas, não usa view, não valida se a chave existe no array e não filtra tipo de parâmetro. Em `/barraca/9` dá erro de índice indefinido no array porque a chave 9 não existe, e em `/barraca/abc` dá erro de chave indefinida também porque o array só tem índices numéricos 1 e 2. No projeto em `etapa-06-resource`, quem faz esse papel na rota `/barracas/{barraca}` é o `routes/web.php`, o `BarracaController` (método `show`) e a view `resources/views/barracas/show.blade.php`.

### A4

Quem transforma `@extends`, `@section` e `@include` é o motor Blade do Laravel no servidor, gerando HTML puro, que é o que o navegador recebe de verdade. Por isso o código-fonte que chega no navegador aparece assim (já com o título montado pelo `@yield` e o CSS do `asset`):

```html
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sobre | Feira Digital</title>
    <link rel="stylesheet" href="http://127.0.0.1:8000/css/estilo.css">
</head>
<body>
    <nav>
```

## Bloco B

### B1

Precisa do PHP (roda o código e o servidor embutido), do Composer (baixa e gerencia os pacotes do Laravel) e do Git (versiona e baixa o código). As versões que apareceram foram:

```text
PHP 8.3.12 (cli) (built: Sep 24 2024 22:08:03) (ZTS Visual C++ 2019 x64)
Composer version 2.8.1 2024-10-04 11:31:01
git version 2.47.0.windows.1
```

### B2

No `composer.json`, a exigência do PHP fica no bloco `require`, na chave `"php"` (algo como `"php": "^8.2"`), e a do Laravel na chave `"laravel/framework"` (algo como `"laravel/framework": "^11.31"`). A versão do Laravel depende da versão do PHP porque cada versão do framework exige uma versão mínima do PHP pra rodar sem erro de sintaxe ou de recurso. A versão instalada aqui é:

```text
Laravel Framework 11.31.0
```

### B3

O comando `composer create-project laravel/laravel feira` baixa o esqueleto do Laravel, instala as dependências na `vendor/`, cria o `.env` e gera a chave da aplicação. Pra colocar no ar usa-se `php artisan serve`. Na revisão usamos dois terminais porque um fica preso rodando o servidor local enquanto o outro fica livre pra rodar comandos `artisan`, `tinker`, `curl` e `git`.

### B4

O `.env` guarda as configurações locais da máquina, como ambiente, modo de depuração e banco. `APP_NAME` é o nome do app, `APP_DEBUG` liga ou desliga os detalhes de erro na tela e `APP_URL` é o endereço base do projeto. Ele não vai pro GitHub porque o `.gitignore` bloqueia o `.env`, e quem clona copia o `.env.example` pra `.env` e roda `php artisan key:generate`.

### B5

| Comando | O que faz |
| :--- | :--- |
| `composer install` | Instala as dependências da pasta `vendor/` com base no `composer.lock`. |
| `composer create-project laravel/laravel feira` | Cria um projeto Laravel novo na pasta `feira`. |
| `php artisan serve` | Sobe o servidor local em `http://127.0.0.1:8000`. |
| `php artisan key:generate` | Gera a `APP_KEY` dentro do `.env`. |
| `php artisan route:list` | Lista todas as rotas registradas na aplicação. |
| `php artisan route:list --except-vendor` | Mostra só as rotas do projeto, escondendo as internas de pacotes. |
| `php artisan tinker` | Abre o terminal interativo pra testar código e helpers como `route()`. |
| `php artisan make:controller PaginaController` | Cria uma classe controller nova. |
| `php artisan make:controller BarracaController --resource` | Cria um controller já com os métodos de resource. |
| `php artisan route:cache` | Compila e salva o cache das rotas. |
| `php artisan route:clear` | Apaga o cache das rotas. |
| `php artisan optimize:clear` | Limpa todos os caches (rotas, views, configuração e eventos). |
| `git status` | Mostra arquivos alterados, novos ou não rastreados. |
| `git add` | Prepara arquivos pro próximo commit. |
| `git commit -m "..."` | Salva um ponto de versão no histórico local. |
| `git push` | Envia os commits locais pro repositório remoto. |

## Bloco C

### C1

| Item | Finalidade | Mexi na revisão? |
| :--- | :--- | :--- |
| `app/Http/Controllers` | Guarda os controllers que recebem requisições e montam respostas. | Sim, criamos/ajustamos controllers como `PaginaController`, `ProdutoController` e `BarracaController`. |
| `app/Models` | Guarda os models de dados/domínio da aplicação. | Não mexemos diretamente pra criar model de banco nessa etapa. |
| `routes` | Guarda os arquivos de rotas (`web.php`, `console.php`). | Sim, organizamos rotas, grupos e resources no `routes/web.php`. |
| `resources/views` | Guarda os templates Blade (`.blade.php`), layouts e parciais. | Sim, criamos/editamos views, layout e menu. |
| `public` | Pasta pública exposta ao servidor web, com `index.php`. | Não alteramos o `index.php`. |
| `public/css` | Guarda arquivos CSS acessíveis direto pela URL. | Sim, usamos o `estilo.css` no layout. |
| `vendor` | Guarda o código do Laravel e bibliotecas instaladas via Composer. | Não, nunca se altera na mão. |
| `config` | Guarda os arquivos de configuração do framework. | Não precisamos alterar manualmente na revisão. |
| `database` | Guarda migrations, seeders, factories e banco SQLite local. | Não criamos tabelas/migrations nessa etapa. |
| `storage/logs` | Guarda os arquivos de log de erros e eventos do sistema. | Não editamos na mão, só consultamos o `laravel.log`. |
| `bootstrap` | Inicializa o app e guarda arquivos de cache gerados (`bootstrap/cache`). | Só indiretamente ao gerar/limpar cache de rotas. |
| `tests` | Guarda testes automatizados do projeto. | Não mexemos nessa revisão. |
| `.env` | Guarda variáveis de ambiente locais da máquina. | Sim, copiamos do `.env.example` e geramos a chave. |
| `.env.example` | Modelo de exemplo das variáveis de ambiente versionado no Git. | Não alteramos. |
| `artisan` | Script CLI que executa os comandos Artisan do Laravel. | Não alteramos. |
| `composer.json` | Define dependências PHP/Composer e scripts do projeto. | Não alteramos. |

### C2

O arquivo fica em `storage/logs/laravel.log`.

```text
[2026-12-09 14:00:00] local.ERROR: Undefined array key 9 {"exception":"[object] (ErrorException(code: 0): Undefined array key 9 at ...
```

### C3

Na pasta `app/Models` vem o `User.php` padrão do Laravel, que representa o modelo de usuário da aplicação. Na revisão a Feira ainda não usa model Eloquent de banco pra produtos e barracas porque os dados estão guardados em arrays/sessão nos controllers (`ProdutoController` e `BarracaController`).

### C4

O `estilo.css` fica em `public/css` porque o servidor web aponta pra pasta `public/`, então só o que está lá dentro pode ser pedido direto pelo navegador, diferente de `resources/`, que fica protegido no servidor. A função `asset('css/estilo.css')` monta a URL completa apontando pra `public/css/estilo.css`.

### C5

O arquivo fica em `vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/resources/views/errors/404.blade.php`. Nunca se edita nada dentro de `vendor` porque a pasta é gerenciada pelo Composer e qualquer alteração some ou quebra na atualização/reinstalação de pacotes.

### C6

Em `bootstrap/app.php`, a configuração de rotas fica dentro de `Application::configure(...)->withRouting(web: __DIR__.'/../routes/web.php', ...)`. Existe também a rota de saúde `health: '/up'`, que responde em `/up`.

## Bloco D

### D1

As rotas das páginas ficam em `routes/web.php`. O `web.php` define rotas web com sessão e CSRF, o `console.php` define comandos de terminal/console, e o projeto não tem `api.php` porque o template base enxuto não criou arquivo separado de rotas de API.

### D2

A rota do Sobre usa o verbo `GET`, o endereço `/sobre`, aponta pra `[PaginaController::class, 'sobre']` e tem o nome `sobre`. `Route::get` atende requisições de leitura/exibição (como abrir página ou link), enquanto `Route::post` atende envio de dados de formulário/ação (como enviar o cadastro de produto).

### D3

Pra passar parâmetro na URL, coloca-se `{id}` no caminho da rota e recebe-se `$id` no método ou closure, usando `->whereNumber('id')` pra exigir apenas números. Em `/produto/7` passa normalmente com `7`, em `/produto/abc` dá `404 Not Found` por causa do `whereNumber`, e em `/produto` sem parâmetro dá `404` porque `{id}` é obrigatório.

```text
7
404 Not Found
404 Not Found
```

### D4

Pra deixar opcional, coloca-se `?` no final do parâmetro na rota (`/saudacao/{nome?}`) e define um valor padrão no argumento da função/método (`string $nome = null` ou valor padrão), pois os dois precisam andar juntos. Se tirar o valor padrão do método e abrir `/saudacao`, dá `ArgumentCountError: Too few arguments to function...` porque falta passar o argumento esperado na assinatura.

### D5

Usa-se `Route::view` quando a página só precisa renderizar uma view simples sem lógica pesada, e controller quando há regra, processamento ou busca de dados. `Route::redirect` faz redirecionamento direto de URL (302 temporário por padrão ou 301 permanente com `permanentRedirect`). O 302 é redirecionamento temporário e o 301 é permanente, indicando que o endereço mudou de vez.

```text
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/ola

HTTP/1.1 301 Moved Permanently
Location: http://127.0.0.1:8000/ola
```

### D6

Com `Route::match(['get', 'post'], '/contato', ...)` o `GET` retorna `200`, o `POST` sem token CSRF válido retorna `419` (`Page Expired`) e o `DELETE` retorna `405` (`Method Not Allowed`) porque o verbo não está na lista permitida. Já `Route::any` aceita qualquer verbo HTTP na rota, então não bloquearia por verbo não permitido (embora o middleware de CSRF ainda barre `POST`/`PUT`/`DELETE` sem token).

```text
HTTP/1.1 200 OK
HTTP/1.1 419 Page Expired
HTTP/1.1 405 Method Not Allowed
```

### D7

Dá-se nome encadeando `->name('nome.da.rota')` na rota ou no grupo. Dar nome evita escrever URL fixa na mão nas views e links: se a URL mudar depois, o link continua funcionando sem quebrar. Ao mudar o endereço de Sobre pra `/quem-somos` mantendo o nome e clicar no menu, o link continua apontando certinho pro novo endereço.

### D8

```text
"http://localhost/saudacao/Ana"
"http://localhost/saudacao"
"http://localhost/soma/2/3"
"http://localhost/barracas/2"
```

A função `route()` recebe o nome da rota no primeiro argumento e os parâmetros (posição ou array associativo) no segundo pra montar a URL correspondente. Aparece `localhost` quando o `APP_URL` no `.env` está configurado como `http://localhost` em vez de `http://127.0.0.1:8000`.

### D9

```text
  GET|HEAD   / ............................ inicio › PaginaController@inicio
  GET|HEAD   admin/painel .................. admin.painel › ViewController
  GET|HEAD   barracas ...................... barracas.index › BarracaController@index
  GET|HEAD   barracas/{barraca} ............ barracas.show › BarracaController@show
  GET|HEAD   produtos ...................... produtos.index › ProdutoController@index
  POST       produtos ...................... produtos.store › ProdutoController@store
  GET|HEAD   produtos/create ............... produtos.create › ProdutoController@create
  GET|HEAD   sobre ......................... sobre › PaginaController@sobre
  GET|HEAD   up ............................
```

As colunas mostram o método HTTP, o endereço (URI), o nome da rota e a ação (controller/método) que atende. O filtro `--name=produtos` ajuda a localizar rotas de um módulo quando dá erro de rota não definida; `--path=admin` filtra apenas as rotas daquela área; e `--method=POST` ajuda a conferir rotas de envio quando ocorre erro 405 ou 419.

### D10

No `routes/web.php`, os grupos evitam repetir o mesmo controller, o mesmo começo de URL (`prefix`) e o mesmo prefixo de nome (`name`). O `'admin.'` tem ponto no final pra concatenar certo com o nome interno (ex.: `admin.painel`). Se desfizesse o grupo, o `route:list` ficaria idêntico, mas o `web.php` ficaria cheio de repetição.

### D11

O cache compila todas as rotas num arquivo único em `bootstrap/cache/routes-v7.php` pra o servidor responder mais rápido. No desenvolvimento é uma armadilha porque rotas novas não funcionam até rodar `php artisan route:clear` (ou `optimize:clear`).

## Bloco E

### E1

Comando: `php artisan make:controller PaginaController`, criado em `app/Http/Controllers/PaginaController.php`. O `namespace` indica o caminho da pasta da classe e `extends Controller` herda recursos base do Laravel. A convenção é nome no singular em PascalCase terminado em `Controller`.

### E2

`[PaginaController::class, 'sobre']` diz ao Laravel pra abrir a classe `PaginaController` e executar o método `sobre()`. O `use App\Http\Controllers\PaginaController;` importa essa classe; sem ele dá o erro `Target class [PaginaController] does not exist`.

### E3

Os parâmetros `{a}` e `{b}` da URL entram na mesma ordem nas variáveis `$a` e `$b` do método `soma(int $a, int $b)`. Da URL eles vêm como texto, mas o `int` antes da variável manda o Laravel converter pra número inteiro automaticamente.

### E4

No `return view('inicio', [...])`, cada chave do array vira uma variável `$` dentro do arquivo Blade. Se apagar a chave `'subtitulo'` no controller, a view estoura `Undefined variable $subtitulo`.

### E5

| Etapa | Arquivo | Linha | Nome da variável |
| :--- | :--- | :--- | :--- |
| Rota | `routes/web.php` | rota `/saudacao/{nome?}` | `{nome?}` |
| Controller | `app/Http/Controllers/PaginaController.php` | método `saudacao` | `$nome` |
| View | `resources/views/saudacao.blade.php` | exibição no Blade | `$nome` |

A view não consegue ler a URL sozinha porque no padrão MVC ela apenas recebe os dados que o controller envia pra ela.

### E6

Cria com `php artisan make:controller BarracaController --resource` (gera os 7 métodos: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`).

| Verbo | Endereço | Método | Nome |
| :--- | :--- | :--- | :--- |
| `GET` | `/barracas` | `index` | `barracas.index` |
| `GET` | `/barracas/create` | `create` | `barracas.create` |
| `POST` | `/barracas` | `store` | `barracas.store` |
| `GET` | `/barracas/{barraca}` | `show` | `barracas.show` |
| `GET` | `/barracas/{barraca}/edit` | `edit` | `barracas.edit` |
| `PUT/PATCH` | `/barracas/{barraca}` | `update` | `barracas.update` |
| `DELETE` | `/barracas/{barraca}` | `destroy` | `barracas.destroy` |

Nas barracas usamos `->only(['index', 'show'])` porque o sistema só lista e mostra detalhes. Ao abrir `/barracas/create` dá 404 Not Found porque as rotas de `create` não foram ativadas: a URL acaba caindo na rota `show` com `{barraca} = "create"`, e como essa chave não existe no array, o `abort(404)` dispara.

### E7

O método `barracas()` é `private` porque é só um ajudante interno do `BarracaController` pra fornecer a lista ao `index()` e ao `show()`, e não uma página acessível por rota. O `abort(404)` interrompe tudo e mostra erro 404 quando pedem um número de barraca que não existe.

### E8

No `ProdutoController::store()`: `Request $request` pega os campos enviados, `validate()` confere as regras, `session()->push()` salva o produto na sessão e `redirect()->route()->with()` manda de volta pra lista com mensagem de sucesso. Ele redireciona (padrão PRG — Post/Redirect/Get) pra evitar que o formulário seja reenviado duplicado se o usuário apertar F5.

## Bloco F

### F1

Ficam na pasta `resources/views/` com a extensão `.blade.php`. Cria com `php artisan make:view barracas.show`. O ponto representa a barra de pasta, então `view('produtos.index')` abre `resources/views/produtos/index.blade.php`.

### F2

`@extends('layouts.app')` herda o layout base; `@section('conteudo')` envolve o conteúdo da página; `@yield('conteudo')` marca no `layouts/app.blade.php` onde esse bloco entra; `@include('partials.menu')` encaixa o menu. Se errar o nome pra `@section('conteudoo')`, a página abre sem erro, mas fica com o miolo vazio.

### F3

Altero o rodapé em `resources/views/layouts/app.blade.php` e o link em `resources/views/partials/menu.blade.php`. Basta editar um arquivo porque todas as páginas herdam o mesmo layout e incluem o mesmo menu.

### F4

Precisa mudar três lugares: adicionar o `<input name="origem">` em `resources/views/produtos/create.blade.php`, validar `'origem' => 'required'` no `store()` do `ProdutoController.php` e exibir na tabela em `resources/views/produtos/index.blade.php`. Nos produtos antigos da sessão que não têm `origem`, daria erro de chave indefinida; evitamos usando `{{ $produto['origem'] ?? 'Não informada' }}`.

### F5

`{{ $nome }}` escapa caracteres HTML e imprime `<i>Ana` como texto puro na tela, impedindo ataques XSS (injeção de `<script>` malicioso). Já `{!! $nome !!}` interpreta o HTML direto e deixa o texto em itálico.

### F6

Em `resources/views/produtos/index.blade.php`, o `@forelse` percorre a lista igual ao `@foreach`, mas já traz o `@empty` embutido pra exibir um aviso caso não exista nenhum produto. O `@if` dentro do loop verifica se a quantidade zerou pra mostrar "Esgotado".

### F7

`action="{{ route('produtos.store') }}"` aponta pra onde enviar; `@csrf` gera um `<input type="hidden" name="_token">` (sem ele dá erro 419 Page Expired); `old('nome')` mantém o texto digitado se a validação falhar; `@error('nome')` exibe o erro do campo.

```html
<input type="hidden" name="_token" value="xK9pL2mQ8vR4tW7yZ1nB5cJ0hG6fD3sA9eU8iO2p" autocomplete="off">
```

## Bloco G

### G1

| Item | Convenção e exemplo do projeto |
| :--- | :--- |
| Controller | Singular PascalCase + Controller (`ProdutoController`). |
| Pasta e view | Pasta plural + ação (`produtos/index.blade.php`). |
| Nome de rota | Plural + ponto + ação (`produtos.index`). |
| URL | Minúsculo no plural (`/produtos`). |
| Métodos resource | `index, create, store, show, edit, update, destroy`. |
| Parâmetro resource | Singular entre chaves (`{barraca}`). |

Na rota `animais`, o Laravel tenta passar pro singular em inglês tirando só o `s`, virando `{animai}`. Corrigimos usando `->parameters(['animais' => 'animal'])`.

### G2

Padroniza o projeto pra qualquer pessoa achar os arquivos rápido e faz o Laravel conectar tudo sem configuração extra. Exemplos: o `Route::resource` gera as 7 rotas sozinho e o parâmetro `{barraca}` da rota chega direto no `$barraca` do controller.

## Bloco H

### H1

| Erro | Camada | Causa e solução |
| :--- | :--- | :--- |
| `'php' não é reconhecido...` | Terminal | PHP fora do PATH do Windows. Adicionar nas variáveis de ambiente. |
| `Failed to listen on 127.0.0.1:8000` | Terminal | Já tem servidor na porta 8000. Fechar o outro ou usar `--port=8001`. |
| `404 Not Found` | Rota/Controller | URL não existe ou caiu no `abort(404)`. Conferir `route:list`. |
| `405 Method Not Allowed` | Rota | Verbo HTTP errado na URL (ex.: POST em rota GET). |
| `419 Page Expired` | View/Rota | Faltou `@csrf` dentro do formulário POST. |
| `Target class [...] does not exist` | Rota | Faltou o `use` do controller no topo do `routes/web.php`. |
| `Route [horario] not defined` | View/Controller | Nome de rota errado no `route()`. Conferir `->name()`. |
| `Missing required parameter...` | View/Controller | Faltou passar parâmetro obrigatório dentro do `route()`. |
| `ArgumentCountError: Too few...` | Controller | Parâmetro opcional `{x?}` sem valor padrão no método. |
| `View [produtos.lista] not found` | Controller/View | Nome da view errado ou arquivo inexistente em `resources/views`. |
| `Undefined variable $produtos` | Controller/View | Faltou passar a chave `'produtos'` no array do `view()`. |
| Página sem estilo CSS | View/Navegador | CSS fora de `public/css` ou sem usar `asset()`. |

### H2

Tirei o `@csrf` de `resources/views/produtos/create.blade.php`, tentei cadastrar e devolvi o `@csrf` logo em seguida. Mudei `route('sobre')` pra `route('nada')` em `resources/views/partials/menu.blade.php`, recarreguei a página e voltei pra `route('sobre')`. Comentei a linha `use App\Http\Controllers\PaginaController;` no `routes/web.php`, abri a página inicial e descomentei a linha depois.

```text
419 | PAGE EXPIRED
Symfony\Component\Routing\Exception\RouteNotFoundException: Route [nada] not defined.
Illuminate\Contracts\Container\BindingResolutionException: Target class [PaginaController] does not exist.
```

## Bloco I

### I1

Cria a view rodando `php artisan make:view contato-feira` e preenche usando `@extends('layouts.app')` e `@section('conteudo')` mostrando `{{ $texto }}` e `{{ $telefone }}`. Depois cria o método `contatoFeira()` em `app/Http/Controllers/PaginaController.php` retornando `view('contato-feira', ['texto' => '...', 'telefone' => '...'])`. Em seguida registra a rota no `routes/web.php` antes do `fallback` com `Route::get('/contato-feira', [PaginaController::class, 'contatoFeira'])->name('contato.feira');` e coloca o link em `resources/views/partials/menu.blade.php` usando `<a href="{{ route('contato.feira') }}">Contato da Feira</a>`. Por fim, testa abrindo `http://127.0.0.1:8000/contato-feira` no navegador.
