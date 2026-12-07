<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginaController extends Controller
{
    public function inicio()
    {
        return view('inicio', [
            'sistema' => 'Estacionamento Campus',
            'tema' => 'Tema 08: gestão de veículos no estacionamento',
        ]);
    }

    public function contato(Request $request)
    {
        // GET exibe o formulário; POST valida a mensagem e devolve uma confirmação temporária.
        if ($request->isMethod('post')) {
            $request->validate(['mensagem' => 'required|min:10']);

            return back()->with('sucesso', 'Mensagem recebida!');
        }

        return view('contato');
    }
}
