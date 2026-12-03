@extends('layouts.app')

@section('titulo', 'Quarto ' . $quarto->getNumero())

@section('conteudo')
    <h2>Quarto {{ $quarto->getNumero() }}</h2>
    <ul>
        <li>Tipo: {{ $quarto->getTipo() }}</li>
        <li>Capacidade: {{ $quarto->getCapacidade() }} pessoa(s)</li>
        <li>Diária: R$ {{ number_format($quarto->calcularDiaria(), 2, ',', '.') }}
            @if ($quarto->calcularDiaria() > 200)
                <span class="destaque-preco">Destaque</span>
            @endif
        </li>
        <li>{{ $quarto->descrever() }}</li>
    </ul>
    <p><a href="{{ route('quartos.index') }}">Voltar para a lista</a></p>
@endsection
