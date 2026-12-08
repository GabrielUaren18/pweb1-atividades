<?php

namespace App\Http\Controllers;

class VagaController extends Controller
{
    private function itens(): array
    {
        // Os dados são exemplos fixos usados pelas telas de listagem e detalhe.
        return [
            1 => ['codigo' => 'V-01', 'localizacao' => 'Bloco A', 'tipo' => 'coberta'],
            2 => ['codigo' => 'V-02', 'localizacao' => 'Bloco A', 'tipo' => 'descoberta'],
            3 => ['codigo' => 'V-03', 'localizacao' => 'Bloco B', 'tipo' => 'acessível'],
        ];
    }

    public function index()
    {
        return view('vagas.index', ['vagas' => $this->itens()]);
    }

    public function show(string $vaga)
    {
        $itens = $this->itens();
        // Confere o formato e a existência antes de acessar o índice do array.
        if (! ctype_digit($vaga) || ! array_key_exists((int) $vaga, $itens)) {
            abort(404);
        }

        return view('vagas.show', [
            'numero' => $vaga,
            'vaga' => $itens[(int) $vaga],
        ]);
    }
}
