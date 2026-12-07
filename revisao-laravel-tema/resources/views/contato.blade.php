@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato</h1>
    <form method="POST" action="{{ route('contato') }}">
        @csrf
        <label for="mensagem">Mensagem:</label>
        <textarea id="mensagem" name="mensagem">{{ old('mensagem') }}</textarea>
        @error('mensagem')
            <p role="alert">{{ $message }}</p>
        @enderror
        <button type="submit">Enviar</button>
    </form>
@endsection
