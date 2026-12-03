@extends('layouts.app')

@section('titulo', 'Cadastrar quarto')

@section('conteudo')
    <h2>Cadastrar quarto</h2>
    <form method="POST" action="{{ route('quartos.store') }}">
        @csrf
        <p>
            <label>Número do quarto<br>
                <input type="number" name="numero" value="{{ old('numero') }}" min="1">
            </label>
            @error('numero') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Diária (R$)<br>
                <input type="number" name="diaria" value="{{ old('diaria') }}" step="0.01" min="0.01">
            </label>
            @error('diaria') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Tipo<br>
                <select name="tipo">
                    <option value="">Selecione</option>
                    <option value="simples" @selected(old('tipo') === 'simples')>Simples</option>
                    <option value="duplo" @selected(old('tipo') === 'duplo')>Duplo</option>
                    <option value="suite" @selected(old('tipo') === 'suite')>Suíte</option>
                </select>
            </label>
            @error('tipo') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <p>
            <label><input type="checkbox" name="vista_para_serra" value="1" @checked(old('vista_para_serra'))> Vista para a serra (duplo)</label>
        </p>
        <p>
            <label><input type="checkbox" name="hidromassagem" value="1" @checked(old('hidromassagem'))> Hidromassagem (suíte)</label>
        </p>
        <button type="submit">Cadastrar</button>
    </form>
@endsection
