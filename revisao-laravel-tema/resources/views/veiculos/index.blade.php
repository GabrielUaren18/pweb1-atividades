@extends('layouts.app')

@section('titulo', 'Veículos')

@section('conteudo')
    <h1>Veículos no estacionamento</h1>
    <p class="page-lead">Consulte os veículos e o custo estimado para duas horas.</p>
    <ul class="data-list">
        {{-- A tarifa é calculada pelo tipo do veículo antes de ser formatada para exibição. --}}
        @forelse ($veiculos as $indice => $veiculo)
            <li class="data-list__item">
                <a href="{{ route('veiculos.show', $indice) }}">{{ $veiculo->getPlaca() }}</a>
                ({{ $veiculo->tipo() }}):
                {{ $veiculo->getModelo() }} — 2 horas custam R$ {{ number_format($veiculo->calcularTarifa(2), 2, ',', '.') }}
            </li>
        @empty
            <li class="data-list__item data-list__item--empty">Nenhum veículo cadastrado.</li>
        @endforelse
    </ul>
@endsection
