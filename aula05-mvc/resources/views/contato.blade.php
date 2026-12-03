@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h2>Contato</h2>
    <p>Fale com a Pousada Serra Verde pelo telefone (88) 3000-0000 ou pelo e-mail contato@pousadaserraverde.com.br.</p>
    <p><a href="{{ route('sobre') }}">Conheça a pousada</a></p>
@endsection
