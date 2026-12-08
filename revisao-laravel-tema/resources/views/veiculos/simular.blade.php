@extends('layouts.app')

@section('titulo', 'Simulação de tarifa')

@section('conteudo')
    <h1>Simulação de tarifa</h1>
    <p class="page-lead">Resumo do valor calculado para a permanência informada.</p>
    <p>Veículo: {{ $veiculo->getPlaca() }} ({{ $veiculo->getModelo() }})</p>
    <p>Tempo: {{ $quantidade }} hora(s)</p>
    <p><strong>Total: R$ {{ number_format($total, 2, ',', '.') }}</strong></p>
    <a class="button" href="{{ route('veiculos.show', ['indice' => $indice]) }}">Voltar ao detalhe</a>
@endsection
