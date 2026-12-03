@extends('layouts.app')

@section('titulo', 'Nova reserva')

@section('conteudo')
    <h2>Nova reserva</h2>
    @error('reserva') <p class="erro">{{ $message }}</p> @enderror
    <form method="POST" action="{{ route('reservas.store') }}">
        @csrf
        <p>
            <label>Nome do hóspede responsável<br>
                <input type="text" name="hospede_nome" value="{{ old('hospede_nome') }}">
            </label>
            @error('hospede_nome') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>CPF<br>
                <input type="text" name="hospede_cpf" value="{{ old('hospede_cpf') }}">
            </label>
            @error('hospede_cpf') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Idade<br>
                <input type="number" name="hospede_idade" value="{{ old('hospede_idade') }}" min="0" max="120">
            </label>
            @error('hospede_idade') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Quarto<br>
                <select name="quarto_numero">
                    <option value="">Selecione</option>
                    @foreach ($quartos as $quarto)
                        <option value="{{ $quarto->getNumero() }}" @selected(old('quarto_numero') == $quarto->getNumero())>
                            {{ $quarto->getNumero() }} - {{ $quarto->getTipo() }} (R$ {{ number_format($quarto->calcularDiaria(), 2, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </label>
            @error('quarto_numero') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Data de entrada<br>
                <input type="date" name="data_entrada" value="{{ old('data_entrada') }}">
            </label>
            @error('data_entrada') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <p>
            <label>Diárias<br>
                <input type="number" name="diarias" value="{{ old('diarias') }}" min="1" max="30">
            </label>
            @error('diarias') <span class="erro">{{ $message }}</span> @enderror
        </p>
        <button type="submit">Reservar</button>
    </form>
@endsection
