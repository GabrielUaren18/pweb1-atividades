# Estacionamento Campus — Revisão Laravel

**Aluno:** Gabriel Uaren

**Tema:** Tema 08 — Gestão de Estacionamento

Continuação do projeto [`sabado-letivo`](../sabado-letivo/), evoluindo as rotas do
estacionamento para grupos e resources. As classes `Veiculo`, `Carro`, `Moto` e
`Caminhonete` mantêm o cálculo polimórfico da tarifa por hora.

## Executar

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

As evidências dos comandos e das páginas verificadas estão em [`respostas.md`](respostas.md).

## Mapa final de rotas

| Verbos | Endereço | Nome | Atendimento |
|---|---|---|---|
| GET\|HEAD | `/` | `inicio` | `PaginaController@inicio` |
| GET\|HEAD | `/admin` | `admin.painel` | `AdminController@painel` |
| GET\|HEAD | `/admin/ajuda` | `admin.ajuda` | `Route::view`, view `admin.ajuda` |
| POST | `/admin/limpar` | `admin.limpar` | `AdminController@limpar` |
| ANY | `/catalogo` | `catalogo.legado` | Redirect permanente 301 para `/veiculos` |
| GET\|POST\|HEAD | `/contato` | `contato` | `PaginaController@contato` |
| ANY | `/eco` | — | Closure, JSON com verbo e dados |
| GET\|HEAD | `/inicio` | — | Closure, redirect 302 para `/` |
| GET\|HEAD | `/manutencao` | — | `Route::view`, status 503 |
| GET\|HEAD | `/sobre` | `sobre` | `Route::view`, view `sobre` com versão |
| GET\|HEAD | `/status` | — | Closure, JSON do sistema |
| GET\|HEAD | `/vagas` | `vagas.index` | `VagaController@index` |
| GET\|HEAD | `/vagas/{vaga}` | `vagas.show` | `VagaController@show` |
| GET\|HEAD | `/veiculos` | `veiculos.index` | `VeiculoController@index` |
| POST | `/veiculos` | `veiculos.store` | `VeiculoController@store` |
| GET\|HEAD | `/veiculos/create` | `veiculos.create` | `VeiculoController@create` |
| GET\|HEAD | `/veiculos/json` | `veiculos.json` | `VeiculoController@json` |
| ANY | `/veiculos/novo` | — | Redirect permanente 301 para `/veiculos/create` |
| GET\|HEAD | `/veiculos/{indice}` | `veiculos.show` | `VeiculoController@show` |
| GET\|HEAD | `/veiculos/{indice}/simular/{quantidade?}` | `veiculos.simular` | `VeiculoController@simular` |
| GET\|HEAD | `/{fallbackPlaceholder}` | — | Fallback, página 404 |
