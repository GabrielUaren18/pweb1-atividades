@extends('layouts.app')

@section('titulo', 'Detalhe do veículo')

@section('conteudo')
    <h1>{{ $veiculo->getPlaca() }}</h1>
    <p class="page-lead">Detalhes e tarifas para este veículo.</p>
    <p>Tipo: {{ $veiculo->tipo() }}</p>
    <p>Modelo: {{ $veiculo->getModelo() }}</p>
    <ul class="data-list data-list--compact">
        <li>1 hora: R$ {{ number_format($veiculo->calcularTarifa(1), 2, ',', '.') }}</li>
        <li>2 horas: R$ {{ number_format($veiculo->calcularTarifa(2), 2, ',', '.') }}</li>
        <li>5 horas: R$ {{ number_format($veiculo->calcularTarifa(5), 2, ',', '.') }}</li>
    </ul>
    <h2>Simular permanência</h2>
    <ul class="data-list data-list--compact">
        <li><a href="{{ route('veiculos.simular', ['indice' => $indice, 'quantidade' => 1]) }}">1 hora</a></li>
        <li><a href="{{ route('veiculos.simular', ['indice' => $indice, 'quantidade' => 2]) }}">2 horas</a></li>
        <li><a href="{{ route('veiculos.simular', ['indice' => $indice, 'quantidade' => 5]) }}">5 horas</a></li>
    </ul>
@endsection
