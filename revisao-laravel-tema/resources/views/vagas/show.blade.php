@extends('layouts.app')

@section('titulo', 'Detalhe da vaga')

@section('conteudo')
    <h1>{{ $vaga['codigo'] }}</h1>
    <p class="page-lead">Detalhes da vaga selecionada.</p>
    <p>Localização: {{ $vaga['localizacao'] }}</p>
    <p>Tipo: {{ $vaga['tipo'] }}</p>
    <a class="button" href="{{ route('vagas.index') }}">Voltar às vagas</a>
@endsection
