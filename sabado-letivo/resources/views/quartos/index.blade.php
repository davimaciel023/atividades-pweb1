@extends('layouts.app')
@section('titulo', 'Quartos')
@section('conteudo')
    <h1>Quartos da pousada</h1>
    <ul>
    @forelse ($quartos as $indice => $quarto)
        <li>
            <a href="{{ route('quartos.show', $indice) }}">{{ $quarto->getNome() }}</a>
            ({{ $quarto->tipo() }}):
            2 noites custam R$ {{ number_format($quarto->calcularPreco(2), 2, ',', '.') }}
        </li>
    @empty
        <li>Nenhum quarto cadastrado.</li>
    @endforelse
    </ul>
@endsection
