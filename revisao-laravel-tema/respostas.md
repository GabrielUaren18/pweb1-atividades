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
