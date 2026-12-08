@extends('layouts.app')

@section('titulo', 'Painel administrativo')

@section('conteudo')
    <h1>Painel administrativo</h1>
    <p class="page-lead">Resumo dos veículos cadastrados nesta sessão.</p>
    <p>Total de veículos: <strong>{{ count($cadastrados) }}</strong></p>
    {{-- Os totais são calculados no controller e exibidos por categoria. --}}
    <ul class="data-list data-list--compact">
        <li class="data-list__item">Carros: {{ $porTipo['carro'] ?? 0 }}</li>
        <li class="data-list__item">Motos: {{ $porTipo['moto'] ?? 0 }}</li>
        <li class="data-list__item">Caminhonetes: {{ $porTipo['caminhonete'] ?? 0 }}</li>
    </ul>

    <form method="POST" action="{{ route('admin.limpar') }}">
        {{-- A limpeza altera apenas os cadastros da sessão de quem enviou o formulário. --}}
        @csrf
        <button class="button" type="submit">Limpar cadastros</button>
    </form>

    <p><a href="{{ route('admin.ajuda') }}">Ajuda</a></p>
@endsection
