# Respostas da revisão

## Tarefa 01 — Ponto de partida

Copiei `sabado-letivo` para esta pasta sem `vendor`, `node_modules` ou `.env`; a pasta
original foi preservada. O `composer install` leu o `composer.lock` e instalou 110 pacotes.
Não se copia `vendor` porque são dependências geradas e podem variar por ambiente; o
`.env` contém configuração local e a chave da aplicação, então usei `.env.example` como
modelo. `php artisan key:generate` criou uma chave de criptografia para esta instalação.
As três migrations executaram com sucesso usando SQLite.

O arquivo `revisao-modelo-respostas.zip` citado no enunciado não estava disponível entre os
arquivos fornecidos. Para não inventar o conteúdo daquele modelo, adaptei o README e este
arquivo diretamente ao PDF e atualizei `.entregaveis`.

Saída de `php artisan route:list --except-vendor` (também salva em `rotas-antes.txt`):

```text
GET|HEAD / .. inicio › routes/web.php:33
GET|HEAD inicio .. routes/web.php:31
GET|HEAD manutencao .. routes/web.php:27
GET|HEAD simular/{quantidade} .. routes/web.php:20
GET|HEAD sobre .. routes/web.php:7
GET|HEAD status .. routes/web.php:11
GET|HEAD veiculos .. veiculos.index › VeiculoController@index
POST veiculos .. veiculos.store › VeiculoController@store
GET|HEAD veiculos/json .. veiculos.json › VeiculoController@json
GET|HEAD veiculos/novo .. veiculos.create › VeiculoController@create
GET|HEAD veiculos/{indice} .. veiculos.show › VeiculoController@show
GET|HEAD {fallbackPlaceholder} .. routes/web.php:49

Showing [12] routes
```

O projeto tinha 12 rotas: 7 closures (incluindo o fallback) e 5 ações de
`VeiculoController`. A saída de `php artisan test` foi: 2 testes aprovados e 2 assertions.

Conferi a continuação do sábado no navegador:

- `/veiculos` listou os três veículos fixos; após cadastrar `TST1A23`, modelo `Etios`, o
  redirecionamento exibiu `TST1A23 cadastrada!` e o novo veículo apareceu na lista.
- `/veiculos/0` mostrou `ABC1D23`, modelo `Sedan`, com tarifas de R$ 6,00, R$ 12,00 e
  R$ 30,00 para 1, 2 e 5 horas.
- `/veiculos/novo` exibiu o formulário de cadastro.

Não foi necessário completar funcionalidades do sábado antes de iniciar as novas tarefas.

## Tarefa 02 — Lendo o mapa de rotas

`php artisan route:list --except-vendor --method=POST`:

```text
 POST veiculos .. veiculos.store › VeiculoController@store

 Showing [1] routes
```

`php artisan route:list --except-vendor --name=veiculos`:

```text
 GET|HEAD veiculos .. veiculos.index › VeiculoController@index
 POST veiculos .. veiculos.store › VeiculoController@store
 GET|HEAD veiculos/json .. veiculos.json › VeiculoController@json
 GET|HEAD veiculos/novo .. veiculos.create › VeiculoController@create
 GET|HEAD veiculos/{indice} .. veiculos.show › VeiculoController@show

 Showing [5] routes
```

`php artisan route:list --except-vendor --path=veiculos`:

```text
 GET|HEAD veiculos .. veiculos.index › VeiculoController@index
 POST veiculos .. veiculos.store › VeiculoController@store
 GET|HEAD veiculos/json .. veiculos.json › VeiculoController@json
 GET|HEAD veiculos/novo .. veiculos.create › VeiculoController@create
 GET|HEAD veiculos/{indice} .. veiculos.show › VeiculoController@show

 Showing [5] routes
```

`php artisan route:list --except-vendor -v`:

```text
 GET|HEAD / .. inicio › routes/web.php:33
 ⇂ web
 GET|HEAD inicio .. routes/web.php:31
 ⇂ web
 GET|HEAD manutencao .. routes/web.php:27
 ⇂ web
 GET|HEAD simular/{quantidade} .. routes/web.php:20
 ⇂ web
 GET|HEAD sobre .. routes/web.php:7
 ⇂ web
 GET|HEAD status .. routes/web.php:11
 ⇂ web
 GET|HEAD veiculos .. veiculos.index › VeiculoController@index
 ⇂ web
 POST veiculos .. veiculos.store › VeiculoController@store
 ⇂ web
 GET|HEAD veiculos/json .. veiculos.json › VeiculoController@json
 ⇂ web
 GET|HEAD veiculos/novo .. veiculos.create › VeiculoController@create
 ⇂ web
 GET|HEAD veiculos/{indice} .. veiculos.show › VeiculoController@show
 ⇂ web
 GET|HEAD {fallbackPlaceholder} .. routes/web.php:49
 ⇂ web

 Showing [12] routes
```

`--name` filtra pelo nome registrado, enquanto `--path` procura o segmento do endereço.
Neste mapa, ambos retornam as mesmas cinco rotas porque todas as rotas de veículos têm
`veiculos` tanto no nome quanto no caminho. O `-v` mostra o middleware `web`; dele dependem
a sessão do cadastro, a validação CSRF do formulário e a persistência de erros/valores
antigos após redirecionamentos de validação.

## Tarefa 03 — Route::view e redirecionamento permanente

`curl.exe -I`:

```text
/catalogo
HTTP/1.1 301 Moved Permanently
Location: /veiculos

/inicio
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000
```

O 301 indica que o endereço antigo foi substituído permanentemente e `/catalogo` agora
aponta para a lista. O 302 de `/inicio` é temporário. A view `/manutencao`, consultada
com `curl.exe -i`, respondeu:

```text
HTTP/1.1 503 Service Unavailable
Content-Type: text/html; charset=utf-8
```

Ela agora renderiza uma página Blade no layout e não apenas texto, mas continua com status
503. No navegador, `/sobre` mostrou o menu, a descrição e `Versão 2.0`. `Route::view` é
adequada para uma view estática que só precisa receber dados; quando há fluxo, validação,
sessão ou regra de negócio, a rota deve chamar um controller.

## Tarefa 04 — Uma rota, vários verbos

No navegador, enviar o formulário `/contato` vazio exibiu `The mensagem field is
required.`; enviar `Olá, gostaria de informações sobre tarifas.` mostrou `Mensagem
recebida!`.

Sem token CSRF, `curl.exe -i -X DELETE http://127.0.0.1:8000/contato` respondeu
`HTTP/1.1 405 Method Not Allowed`; `curl.exe -i -X POST .../contato` respondeu
`HTTP/1.1 419 unknown status`.

`curl.exe -i "http://127.0.0.1:8000/eco?x=1"` respondeu `HTTP/1.1 200 OK`,
`Content-Type: application/json` e:

```json
{"verbo":"GET","dados":{"x":"1"}}
```

`curl.exe -i -X PUT http://127.0.0.1:8000/eco` respondeu
`HTTP/1.1 419 unknown status`: o `Route::any` reconhece PUT, mas o middleware CSRF do
grupo `web` interrompe a requisição sem um token válido, antes da closure. DELETE em
`/contato` não tem rota correspondente e por isso resulta em 405; POST corresponde à rota,
mas sem token válido recebe 419 do middleware.

## Tarefa 05 — Parâmetros para o controller

Os resultados observados para `/veiculos/0/simular`, `/veiculos/0/simular/2.5`,
`/veiculos/0/simular/2.5?formato=json` e `/veiculos/99/simular/2` foram,
respectivamente: HTML 200 com 1 hora e R$ 6,00; HTML 200 com 2.5 horas e R$ 15,00;
JSON 200; e 404. O corpo JSON foi:

```json
{"veiculo":"ABC1D23","quantidade":2.5,"total":15}
```

No detalhe de `/veiculos/0`, os links de simulação apontaram para
`/veiculos/0/simular/1`, `/veiculos/0/simular/2` e `/veiculos/0/simular/5`.
O primeiro segmento variável da rota preenche `$indice`, o próximo preenche
`$quantidade`; a ausência do último usa o padrão `1`. Laravel injeta o objeto
`Illuminate\Http\Request` do request atual pelo container, não pela URL. O query string
`formato=json` é lido por `$request->query()`.

Retirando temporariamente `= 1` e abrindo `/veiculos/0/simular`, obtive HTTP 500 e:

```text
ArgumentCountError: Too few arguments to function
App\Http\Controllers\VeiculoController::simular(), 2 passed in
Illuminate\Routing\ControllerDispatcher.php on line 46 and exactly 3 expected
```

Sem o valor padrão, a rota opcional fornece apenas `Request` e `indice`, mas o método exige
também `quantidade`. Restaurei `= 1`; o mesmo endereço voltou a mostrar 1 hora e R$ 6,00.

## Tarefa 06 — Agrupando as rotas

Salvei os mapas em `rotas-t05.txt` e `rotas-t06.txt`. A saída de
`git diff --no-index rotas-t05.txt rotas-t06.txt` foi:

```diff
diff --git a/rotas-t05.txt b/rotas-t06.txt
index 556626e..47a206e 100644
--- a/rotas-t05.txt
+++ b/rotas-t06.txt
@@ -1,19 +1,19 @@
 
- GET|HEAD / .. inicio › routes/web.php:36
+ GET|HEAD / .. inicio › PaginaController@inicio
  ANY catalogo .. catalogo.legado › Illuminate\Routing › RedirectController
- GET|POST|HEAD contato .. contato › routes/web.php:11
- ANY eco .. routes/web.php:21
- GET|HEAD inicio .. routes/web.php:34
+ GET|POST|HEAD contato .. contato › PaginaController@contato
+ ANY eco .. routes/web.php:17
+ GET|HEAD inicio .. routes/web.php:30
  GET|HEAD manutencao .. 
  GET|HEAD sobre .. sobre
- GET|HEAD status .. routes/web.php:25
+ GET|HEAD status .. routes/web.php:21
  GET|HEAD veiculos .. veiculos.index › VeiculoController@index
  POST veiculos .. veiculos.store › VeiculoController@store
  GET|HEAD veiculos/json .. veiculos.json › VeiculoController@json
  GET|HEAD veiculos/novo .. veiculos.create › VeiculoController@create
  GET|HEAD veiculos/{indice} .. veiculos.show › VeiculoController@show
  GET|HEAD veiculos/{indice}/simular/{quantidade?} .. veiculos.simular › VeiculoController@simular
- GET|HEAD {fallbackPlaceholder} .. routes/web.php:56
+ GET|HEAD {fallbackPlaceholder} .. routes/web.php:50
 
  Showing [15] routes
```

As ações de `/` e `/contato` mudaram de closures para `PaginaController@inicio` e
`PaginaController@contato`. Os números de linha de outras closures e do fallback mudaram
porque o `web.php` foi reorganizado; a lista de rotas e os nomes de `veiculos.*` não mudaram.
O grupo de veículos reúne controller, prefixo `veiculos` e prefixo de nomes `veiculos.` sem
alterar suas seis rotas. `web.php` tinha 58 linhas antes e ficou com 52: os dois grupos
eliminaram a repetição do controller/URI/nome e concentraram as ações de página. O mapa
continuou com 15 rotas antes e depois do agrupamento.

## Tarefa 07 — Uma área administrativa

`php artisan route:list --path=admin`:

```text
 GET|HEAD admin .. admin.painel › AdminController@painel
 GET|HEAD admin/ajuda .. admin.ajuda
 POST admin/limpar .. admin.limpar › AdminController@limpar

 Showing [3] routes
```

Após limpar o cadastro de teste anterior, cadastrei `ADM1A23` (City) e `ADM2B34` (Civic)
no navegador. `/veiculos` mostrou os dois novos veículos; `/admin` mostrou total 2, Carros
2, Motos 0 e Caminhonetes 0. Ao enviar o formulário **Limpar cadastros**, o painel exibiu
`Cadastros apagados.` e todos os totais foram a zero. Ao abrir `/veiculos` novamente,
restaram os três veículos fixos e nenhum dos dois cadastrados na sessão.

Sem o ponto de `->name('admin.')`, o route list mostrou `adminpainel`, `adminajuda` e
`adminlimpar`. Como o menu chama `route('admin.painel')`, `/` respondeu HTTP 500 com
`Route [admin.painel] not defined.`. O grupo concatena o prefixo de nome com o nome de cada
rota, portanto o ponto é o separador necessário. Restaurei `admin.`; as três rotas voltaram
aos nomes acima e `/` respondeu HTTP 200.

## Tarefa 08 — Do grupo ao resource

`php artisan route:list --name=veiculos`:

```text
 GET|HEAD veiculos .. veiculos.index › VeiculoController@index
 POST veiculos .. veiculos.store › VeiculoController@store
 GET|HEAD veiculos/create .. veiculos.create › VeiculoController@create
 GET|HEAD veiculos/json .. veiculos.json › VeiculoController@json
 GET|HEAD veiculos/{indice} .. veiculos.show › VeiculoController@show
 GET|HEAD veiculos/{indice}/simular/{quantidade?} .. veiculos.simular › VeiculoController@simular

 Showing [6] routes
```

Sem `->parameters(['veiculos' => 'indice'])`, `php artisan route:list --name=veiculos.show`
mostrou `GET|HEAD veiculos/{veiculo}`. Mantive o parâmetro como `indice` para os métodos
e links existentes. O menu continuou funcionando porque usa o nome `veiculos.create`, que
o resource mantém mesmo mudando o endereço para `/veiculos/create`. `curl.exe -I
/veiculos/novo` respondeu `HTTP/1.1 301 Moved Permanently`, `Location: /veiculos/create`.

Antes do padrão global, `/veiculos/abc` encontrou o show do resource e respondeu HTTP 500:
`VeiculoController::show(): Argument #1 ($indice) must be of type int, string given`. Com
`Route::pattern('indice', '[0-9]+')`, o caminho deixou de corresponder ao show e passou a
responder 404 pela rota fallback. No projeto de sábado, o show declarado manualmente já
tinha `whereNumber('indice')`; a rota show gerada pelo resource não herdou essa restrição.

Sem o padrão, movi temporariamente o redirect para depois do resource: `/veiculos/novo`
foi capturado por `veiculos/{indice}` e gerou o mesmo erro de tipo 500, por isso o redirect
precisa ficar antes do resource. Com o padrão ativo, a mesma mudança temporária ainda
respondeu 301 para `/veiculos/create`, pois `novo` não satisfaz o padrão numérico. Deixei
o redirect acima do resource no código final.

## Tarefa 09 — Segundo resource, somente leitura

`php artisan route:list --name=vagas`:

```text
 GET|HEAD vagas .. vagas.index › VagaController@index
 GET|HEAD vagas/{vaga} .. vagas.show › VagaController@show

 Showing [2] routes
```

Como `vagas` tem plural regular, o parâmetro padrão é `{vaga}`. Para o resource de veículos,
usar `except(['edit', 'update', 'destroy'])` equivaleria ao `only(['index', 'create',
'store', 'show'])` da Tarefa 08; nesse caso `except` enumera três ações, contra quatro em
`only`. Para este resource somente de leitura, `only(['index', 'show'])` seria menor que o
`except` exigido, que precisa listar as outras cinco ações.

`/vagas/create` foi atendida pela rota `vagas.show` (`GET|HEAD vagas/{vaga}`), pois não há
rota `vagas.create`; o identificador `create` não corresponde a nenhuma das três vagas e o
método respondeu 404. Não deixei as sete ações do resource com métodos vazios: isso
publicaria rotas de cadastro, edição e exclusão que o sistema não implementa e daria a
impressão incorreta de que essas operações são suportadas.

## Tarefa 10 — Cache, mapa final e revisão

### Cache de rotas

`php artisan route:cache` respondeu `Routes cached successfully.`. Depois acrescentei
temporariamente `/cache-probe`; com o cache antigo, `route:list --path=cache-probe` informou
que não havia rotas correspondentes e o GET respondeu HTTP 404. Após
`php artisan route:clear` (`Route cache cleared successfully.`), o mesmo GET respondeu
`Route cache cleared` e HTTP 200. Durante o desenvolvimento, o cache pode esconder
alterações recentes e levar a testar um mapa diferente do arquivo atual.

### Nome duplicado

Dei temporariamente a `/catalogo` o nome já usado por `veiculos.index`. `php artisan
route:cache` retornou:

```text
LogicException
Unable to prepare route [catalogo] for serialization. Another route has already been
assigned name [veiculos.index].
```

Depois de `route:clear`, a página inicial continuou renderizando. O link **Veículos** no
navegador apontou para `http://127.0.0.1:8000/veiculos`; `route('veiculos.index')` também
resolveu para o URI `veiculos`. O route list revelou os dois registros com esse nome, mas o
helper continuou usando a rota resource. O cache recusa a duplicidade para evitar nomes
ambíguos e links com destino imprevisível. Removi o nome duplicado e restaurei
`catalogo.legado`.

### Comparação dos mapas

`rotas-antes.txt` contém 12 rotas e 7 closures; `rotas-depois.txt` contém 21 rotas e 4
closures. A saída de `git diff --no-index rotas-antes.txt rotas-depois.txt` foi:

```diff
diff --git a/rotas-antes.txt b/rotas-depois.txt
index 5564628..3a40fe4 100644
--- a/rotas-antes.txt
+++ b/rotas-depois.txt
@@ -1,16 +1,25 @@

- GET|HEAD / .. inicio › routes/web.php:33
- GET|HEAD inicio .. routes/web.php:31
- GET|HEAD manutencao .. routes/web.php:27
- GET|HEAD simular/{quantidade} .. routes/web.php:20
- GET|HEAD sobre .. routes/web.php:7
- GET|HEAD status .. routes/web.php:11
+ GET|HEAD / .. inicio › PaginaController@inicio
+ GET|HEAD admin .. admin.painel › AdminController@painel
+ GET|HEAD admin/ajuda .. admin.ajuda
+ POST admin/limpar .. admin.limpar › AdminController@limpar
+ ANY catalogo .. catalogo.legado › Illuminate\Routing › RedirectController
+ GET|POST|HEAD contato .. contato › PaginaController@contato
+ ANY eco .. routes/web.php:19
+ GET|HEAD inicio .. routes/web.php:32
+ GET|HEAD manutencao ..
+ GET|HEAD sobre .. sobre
+ GET|HEAD status .. routes/web.php:23
+ GET|HEAD vagas .. vagas.index › VagaController@index
+ GET|HEAD vagas/{vaga} .. vagas.show › VagaController@show
  GET|HEAD veiculos .. veiculos.index › VeiculoController@index
  POST veiculos .. veiculos.store › VeiculoController@store
+ GET|HEAD veiculos/create .. veiculos.create › VeiculoController@create
  GET|HEAD veiculos/json .. veiculos.json › VeiculoController@json
- GET|HEAD veiculos/novo .. veiculos.create › VeiculoController@create
+ ANY veiculos/novo .. Illuminate\Routing › RedirectController
  GET|HEAD veiculos/{indice} .. veiculos.show › VeiculoController@show
+ GET|HEAD veiculos/{indice}/simular/{quantidade?} .. veiculos.simular › VeiculoController@simular
- GET|HEAD {fallbackPlaceholder} .. routes/web.php:49
+ GET|HEAD {fallbackPlaceholder} .. routes/web.php:64

- Showing [12] routes
+ Showing [21] routes
```

As rotas nomeadas de veículos para lista, cadastro, gravação, JSON e detalhe mantiveram
seus nomes; `veiculos.create` agora aponta para `/veiculos/create`, e a simulação recebeu
`veiculos.simular`. Foram acrescentadas `contato`, `catalogo.legado`, `admin.*` e `vagas.*`.
O endereço antigo `/simular/{quantidade}` foi substituído pela simulação ligada a um veículo;
foram adicionados `/eco`, `/admin`, `/vagas` e seus detalhes, e `/veiculos/novo` agora redireciona.

### Doze perguntas de revisão

1. **O que é uma rota e por que usar rotas?** É o mapeamento de um método HTTP e endereço
   para uma ação da aplicação. O Laravel centraliza esse mapeamento em vez de expor arquivos
   diretamente, permitindo controlar acesso, validação e resposta.
2. **O que vai em `routes/web.php`? Por que não há `api.php` e como criá-lo?** Nele ficam as
   rotas web, com middleware de sessão e CSRF. O esqueleto atual não cria `routes/api.php`
   por padrão; `php artisan install:api` cria o arquivo e instala a configuração de API.
3. **Diferença entre `{nome}` e `{nome?}`?** O primeiro é obrigatório; o segundo é opcional.
   O método também precisa declarar um valor padrão para o argumento opcional.
4. **Quando usar `Route::view` ou `Route::redirect`?** `Route::view` entrega uma view sem
   lógica de controller; `Route::redirect` encaminha para outro endereço. 302 é temporário;
   301 informa que a mudança é permanente.
5. **Para que servem `Route::any` e `Route::match`? Por que POST via curl recebe 419?**
   `any` aceita todos os verbos suportados pelo router; `match` limita a lista informada.
   Um POST sem token CSRF válido é interrompido pelo middleware web com 419.
6. **Por que nomear rotas e o que `route()` faz?** Nomes evitam espalhar URLs fixas pelo
   código; `route()` gera o endereço correspondente e substitui parâmetros.
7. **Por que usar controller e como a rota indica o método?** O controller organiza o fluxo
   fora do arquivo de rotas. A rota pode indicar `[Controller::class, 'metodo']` ou usar
   `Route::controller(...)` e apontar o nome do método.
8. **Como o parâmetro da URL chega ao controller e à view?** O router captura o segmento
   que corresponde a `{indice}` e o entrega ao argumento do método; o controller então
   passa o valor à view, por exemplo com `compact()`.
9. **O que fazem `@extends`, `@section`, `@yield` e `@include`?** `@extends` escolhe um
   layout; `@section` fornece conteúdo; `@yield` marca o ponto de inserção; `@include`
   reutiliza um partial.
10. **O que economiza um grupo?** Evita repetir configuração comum. `Route::controller`
    define o controller; `prefix` acrescenta um segmento às URLs; `name` acrescenta um
    prefixo aos nomes.
11. **O que cria `Route::resource` e `make:controller --resource`?** O resource registra
    as sete ações convencionais (index, create, store, show, edit, update e destroy);
    `make:controller --resource` gera os métodos correspondentes. `only` mantém ações
    selecionadas e `except` remove ações selecionadas.
12. **Para que servem `route:cache` e `route:clear`?** O primeiro compila as rotas para
    inicialização mais rápida; o segundo apaga o cache. Não se deve manter cache durante o
    desenvolvimento porque mudanças nas rotas ficam ocultas até limpar ou regenerar o cache.
