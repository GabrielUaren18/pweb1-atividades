@extends('layouts.app')

@section('titulo', 'Vagas do estacionamento')

@section('conteudo')
    <h1>Vagas do estacionamento</h1>
    <ul>
        @foreach ($vagas as $numero => $vaga)
            <li>
                <a href="{{ route('vagas.show', ['vaga' => $numero]) }}">
                    {{ $vaga['codigo'] }} — {{ $vaga['localizacao'] }} ({{ $vaga['tipo'] }})
                </a>
            </li>
        @endforeach
    </ul>
@endsection
