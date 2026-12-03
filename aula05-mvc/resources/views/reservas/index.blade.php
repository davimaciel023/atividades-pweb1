@extends('layouts.app')

@section('titulo', 'Reservas')

@section('conteudo')
    <h2>Reservas</h2>
    <p><a href="{{ route('reservas.create') }}">Nova reserva</a></p>
    <table>
        <thead>
            <tr>
                <th>Hóspede responsável</th>
                <th>Quarto</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reservas as $indice => $reserva)
                <tr>
                    <td>{{ $reserva->getHospedes()[0]->getNome() }}</td>
                    <td>{{ $reserva->getQuarto()->getNumero() }} ({{ $reserva->getQuarto()->getTipo() }})</td>
                    <td>R$ {{ number_format($reserva->calcularTotal(), 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('reservas.show', $indice) }}">Detalhes</a>
                        <form method="POST" action="{{ route('reservas.destroy', $indice) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Nenhuma reserva cadastrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
