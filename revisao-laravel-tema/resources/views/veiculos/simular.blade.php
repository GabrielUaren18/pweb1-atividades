@extends('layouts.app')

@section('titulo', 'Simulação de tarifa')

@section('conteudo')
    <h1>Simulação de tarifa</h1>
    <p>Veículo: {{ $veiculo->getPlaca() }} ({{ $veiculo->getModelo() }})</p>
    <p>Tempo: {{ $quantidade }} hora(s)</p>
    <p>Total: R$ {{ number_format($total, 2, ',', '.') }}</p>
    <a href="{{ route('veiculos.show', ['indice' => $indice]) }}">Voltar ao detalhe</a>
@endsection
