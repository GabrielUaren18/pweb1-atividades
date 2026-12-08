@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato</h1>
    <p class="page-lead">Envie uma mensagem para a equipe do Estacionamento Campus.</p>
    <form class="form-stack" method="POST" action="{{ route('contato') }}">
        {{-- O token CSRF protege o envio e old() preserva o texto após uma validação. --}}
        @csrf
        <div class="form-field">
            <label for="mensagem">Mensagem</label>
            <textarea id="mensagem" name="mensagem">{{ old('mensagem') }}</textarea>
        </div>
        @error('mensagem')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
        <button type="submit">Enviar</button>
    </form>
@endsection
