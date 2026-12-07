<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\VeiculoController;

Route::view('/sobre', 'sobre', ['versao' => '2.0'])->name('sobre');
Route::view('/manutencao', 'manutencao', [], 503);
Route::permanentRedirect('/catalogo', '/veiculos')->name('catalogo.legado');

Route::match(['get', 'post'], '/contato', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate(['mensagem' => 'required|min:10']);

        return back()->with('sucesso', 'Mensagem recebida!');
    }

    return view('contato');
})->name('contato');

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

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Estacionamento Campus',
        'tema' => 'Tema 08: gestão de veículos no estacionamento',
    ]);
})->name('inicio');

Route::get('/veiculos', [VeiculoController::class, 'index'])->name('veiculos.index');
Route::get('/veiculos/novo', [VeiculoController::class, 'create'])->name('veiculos.create');
Route::post('/veiculos', [VeiculoController::class, 'store'])->name('veiculos.store');
Route::get('/veiculos/json', [VeiculoController::class, 'json'])->name('veiculos.json');
Route::get('/veiculos/{indice}/simular/{quantidade?}', [VeiculoController::class, 'simular'])
    ->whereNumber('indice')
    ->where('quantidade', '[0-9]+(\.[0-9]+)?')
    ->name('veiculos.simular');
Route::get('/veiculos/{indice}', [VeiculoController::class, 'show'])
    ->whereNumber('indice')
    ->name('veiculos.show');

// Esta é a última rota: captura qualquer endereço que não tenha sido definido acima.
Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});
