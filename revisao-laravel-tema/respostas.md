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
