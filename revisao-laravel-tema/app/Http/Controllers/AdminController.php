<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function painel()
    {
        $cadastrados = session('veiculos', []);
        $porTipo = array_count_values(array_column($cadastrados, 'tipo'));

        return view('admin.painel', compact('cadastrados', 'porTipo'));
    }

    public function limpar()
    {
        session()->forget('veiculos');

        return redirect()->route('admin.painel')
            ->with('sucesso', 'Cadastros apagados.');
    }
}
