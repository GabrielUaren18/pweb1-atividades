@extends('layouts.app')

@section('titulo', 'Sobre o estacionamento')

@section('conteudo')
    <h1>Sobre o Estacionamento Campus</h1>
    <p class="page-lead">O sistema organiza veículos e calcula a tarifa de permanência de acordo com o tipo.</p>
    <p>Versão {{ $versao }}</p>
@endsection
