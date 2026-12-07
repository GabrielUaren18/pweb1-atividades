<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\VagaController;
use App\Http\Controllers\VeiculoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503);
Route::permanentRedirect('/catalogo', '/veiculos')->name('catalogo.legado');

Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

// Aceita qualquer verbo HTTP e devolve o método usado junto com os dados enviados.
Route::any('/eco', function (Request $request) {
    return ['verbo' => $request->method(), 'dados' => $request->all()];
});

Route::get('/status', function () {
    return [
        'sistema' => 'Estacionamento Campus',
        'tema' => 'Tema 08: gestão de estacionamento',
        'autor' => 'Gabriel Uaren',
        'versao' => '1.0',
    ];
});

Route::get('/inicio', fn () => redirect('/', 302));

// Compartilha prefixo, nome e controller entre as rotas de veículos.
Route::controller(VeiculoController::class)
    ->prefix('veiculos')
    ->name('veiculos.')
    ->group(function () {
        Route::get('/json', 'json')->name('json');
        // quantidade é opcional; a restrição aceita valores inteiros ou decimais.
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });

Route::permanentRedirect('/veiculos/novo', '/veiculos/create');

// Gera somente as ações necessárias e nomeia o parâmetro da rota como "indice".
Route::resource('veiculos', VeiculoController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['veiculos' => 'indice']);

// Agrupa as rotas administrativas com prefixo, nomes e controller em comum.
Route::prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

// Vagas oferece apenas listagem e consulta, sem rotas para alterar dados.
Route::resource('vagas', VagaController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy']);

// Esta é a última rota: captura qualquer endereço que não tenha sido definido acima.
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});
