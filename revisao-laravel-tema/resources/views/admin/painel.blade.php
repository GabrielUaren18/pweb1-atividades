@extends('layouts.app')

@section('titulo', 'Painel administrativo')

@section('conteudo')
    <h1>Painel administrativo</h1>
    <p>Total de veículos cadastrados nesta sessão: {{ count($cadastrados) }}</p>
    <ul>
        <li>Carros: {{ $porTipo['carro'] ?? 0 }}</li>
        <li>Motos: {{ $porTipo['moto'] ?? 0 }}</li>
        <li>Caminhonetes: {{ $porTipo['caminhonete'] ?? 0 }}</li>
    </ul>

    <form method="POST" action="{{ route('admin.limpar') }}">
        @csrf
        <button type="submit">Limpar cadastros</button>
    </form>

    <p><a href="{{ route('admin.ajuda') }}">Ajuda</a></p>
@endsection
