@extends('layouts.app')
@section('titulo', 'Cadastrar quarto')
@section('conteudo')
    <h1>Cadastrar quarto</h1>
    <form method="POST" action="{{ route('quartos.store') }}">
        @csrf
        <p>Tipo:
            <select name="tipo">
                <option value="simples" @selected(old('tipo') === 'simples')>Simples</option>
                <option value="duplo" @selected(old('tipo') === 'duplo')>Duplo</option>
                <option value="suite" @selected(old('tipo') === 'suite')>Suíte</option>
            </select>
        </p>
        @error('tipo') <small class="erro">{{ $message }}</small> @enderror

        <p>Nome: <input name="nome" value="{{ old('nome') }}"></p>
        @error('nome') <small class="erro">{{ $message }}</small> @enderror

        <p>Diária: <input name="diaria" value="{{ old('diaria') }}"></p>
        @error('diaria') <small class="erro">{{ $message }}</small> @enderror

        <p><button>Cadastrar</button></p>
    </form>
@endsection
