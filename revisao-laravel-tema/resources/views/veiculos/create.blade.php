@extends('layouts.app')

@section('titulo', 'Cadastrar veículo')

@section('conteudo')
    <h1>Cadastrar veículo</h1>
    <p class="page-lead">Informe os dados para adicionar um veículo à sua sessão.</p>
    <form class="form-stack" method="POST" action="{{ route('veiculos.store') }}">
        {{-- O token protege o envio e old() mantém os dados se a validação pedir correções. --}}
        @csrf
        <div class="form-field">
            <label for="tipo">Tipo</label>
            <select id="tipo" name="tipo">
                <option value="carro" @selected(old('tipo') === 'carro')>Carro</option>
                <option value="moto" @selected(old('tipo') === 'moto')>Moto</option>
                <option value="caminhonete" @selected(old('tipo') === 'caminhonete')>Caminhonete</option>
            </select>
            @error('tipo') <small class="field-error">{{ $message }}</small> @enderror
        </div>
        <div class="form-field">
            <label for="placa">Placa</label>
            <input id="placa" name="placa" value="{{ old('placa') }}">
            @error('placa') <small class="field-error">{{ $message }}</small> @enderror
        </div>
        <div class="form-field">
            <label for="modelo">Modelo</label>
            <input id="modelo" name="modelo" value="{{ old('modelo') }}">
            @error('modelo') <small class="field-error">{{ $message }}</small> @enderror
        </div>
        <button type="submit">Cadastrar veículo</button>
    </form>
@endsection
