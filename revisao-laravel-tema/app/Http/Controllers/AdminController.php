<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function painel()
    {
        // Lê os cadastros da sessão atual para contar os veículos por tipo.
        $cadastrados = session('veiculos', []);
        $porTipo = array_count_values(array_column($cadastrados, 'tipo'));

        return view('admin.painel', compact('cadastrados', 'porTipo'));
    }

    public function limpar()
    {
        // Remove os cadastros desta sessão e preserva os demais visitantes.
        session()->forget('veiculos');

        return redirect()->route('admin.painel')
            ->with('sucesso', 'Cadastros apagados.');
    }
}
