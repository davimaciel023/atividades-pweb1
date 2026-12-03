@extends('layouts.app')
@section('titulo', 'Página não encontrada')
@section('conteudo')
    <h1>Página não encontrada</h1>
    <p>Esse endereço não existe na pousada. <a href="{{ route('inicio') }}">Voltar ao início</a></p>
@endsection
