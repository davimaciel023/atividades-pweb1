@extends('layouts.app')

@section('titulo', 'Inscrição')

@section('conteudo')
    <h1>Inscrição de produtores</h1>

    @if (session('mensagem'))
        <p><strong>{{ session('mensagem') }}</strong></p>
    @endif

    <form method="POST" action="{{ route('inscricao.store') }}">
        @csrf

        <p>
            <label>Nome: <input type="text" name="nome" value="{{ old('nome') }}"></label>
            @error('nome') <span>{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Email: <input type="text" name="email" value="{{ old('email') }}"></label>
            @error('email') <span>{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Produto: <input type="text" name="produto" value="{{ old('produto') }}"></label>
            @error('produto') <span>{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Quantidade: <input type="text" name="quantidade" value="{{ old('quantidade') }}"></label>
            @error('quantidade') <span>{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Telefone: <input type="text" name="telefone" value="{{ old('telefone') }}"></label>
            @error('telefone') <span>{{ $message }}</span> @enderror
        </p>

        <button type="submit">Enviar</button>
    </form>
@endsection
