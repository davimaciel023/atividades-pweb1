@extends('layouts.app')

@section('titulo', $produto['nome'])

@section('conteudo')
    <h1>{{ $produto['nome'] }}</h1>
    <p>{{ $produto['descricao'] }}</p>
    <p>Preço: R$ {{ number_format($produto['preco'], 2, ',', '.') }}</p>
    <p>Categoria: {{ $produto['categoria'] }}</p>
    <p>Estoque: {{ $produto['estoque'] }}</p>
    <p><a href="{{ route('produtos.index') }}">Voltar para produtos</a> (código {{ $id }})</p>
@endsection
