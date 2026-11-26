@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    @isset ($categoria)
        <h1>Produtos: {{ $categoria }}</h1>
    @else
        <h1>Produtos</h1>
    @endisset
    <ul>
        @foreach ($produtos as $id => $produto)
            <li>
                <a href="{{ route('produtos.show', $id) }}">{{ $produto['nome'] }}</a>
                @if ($produto['estoque'] > 0)
                    - Estoque: {{ $produto['estoque'] }}
                @else
                    - Esgotado
                @endif
            </li>
        @endforeach
    </ul>
@endsection
