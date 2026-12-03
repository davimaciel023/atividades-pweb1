@extends('layouts.app')
@section('titulo', $quarto->getNome())
@section('conteudo')
    <h1>{{ $quarto->getNome() }}</h1>
    <p>Tipo: {{ $quarto->tipo() }}</p>
    <p>Diária: R$ {{ number_format($quarto->getDiaria(), 2, ',', '.') }}</p>
    <h3>Preço por estadia</h3>
    <ul>
        <li>1 noite: R$ {{ number_format($quarto->calcularPreco(1), 2, ',', '.') }}</li>
        <li>2 noites: R$ {{ number_format($quarto->calcularPreco(2), 2, ',', '.') }}</li>
        <li>5 noites: R$ {{ number_format($quarto->calcularPreco(5), 2, ',', '.') }}</li>
    </ul>
    <p><a href="{{ route('quartos.index') }}">Voltar à lista</a></p>
@endsection
