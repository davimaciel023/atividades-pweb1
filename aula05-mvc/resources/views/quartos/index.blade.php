@extends('layouts.app')

@section('titulo', 'Quartos')

@section('conteudo')
    <h2>Quartos da pousada</h2>
    <p><a href="{{ route('quartos.create') }}">Cadastrar novo quarto</a></p>
    <table>
        <thead>
            <tr>
                <th>Quarto</th>
                <th>Descrição</th>
                <th>Diária</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($quartos as $quarto)
                <tr>
                    <td>{{ $quarto->getNumero() }} ({{ $quarto->getTipo() }})</td>
                    <td>{{ $quarto->descrever() }}</td>
                    <td>
                        R$ {{ number_format($quarto->calcularDiaria(), 2, ',', '.') }}
                        @if ($quarto->calcularDiaria() > 200)
                            <span class="destaque-preco">Destaque</span>
                        @endif
                    </td>
                    <td><a href="{{ route('quartos.show', $quarto->getNumero()) }}">Detalhes</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Nenhum quarto cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
