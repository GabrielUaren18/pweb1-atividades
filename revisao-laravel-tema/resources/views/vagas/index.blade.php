@extends('layouts.app')

@section('titulo', 'Vagas do estacionamento')

@section('conteudo')
    <h1>Vagas do estacionamento</h1>
    <p class="page-lead">Consulte a localização e o tipo de cada vaga.</p>
    <ul class="data-list">
        {{-- Cada item leva à página com os detalhes da vaga selecionada. --}}
        @foreach ($vagas as $numero => $vaga)
            <li class="data-list__item">
                <a class="button" href="{{ route('vagas.show', ['vaga' => $numero]) }}">
                    {{ $vaga['codigo'] }} — {{ $vaga['localizacao'] }} ({{ $vaga['tipo'] }})
                </a>
            </li>
        @endforeach
    </ul>
@endsection
