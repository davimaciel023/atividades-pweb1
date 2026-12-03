@extends('layouts.app')

@section('titulo', 'Reserva')

@section('conteudo')
    <h2>Reserva #{{ $reserva->getCodigo() }}</h2>
    <ul>
        <li>Quarto: {{ $reserva->getQuarto()->getNumero() }} ({{ $reserva->getQuarto()->getTipo() }})</li>
        <li>Entrada: {{ $reserva->getDataEntrada()->format('d/m/Y') }} | Saída: {{ $reserva->getDataSaida()->format('d/m/Y') }}</li>
        <li>Diárias: {{ $reserva->getDiarias() }}</li>
        <li>Café por dia: R$ {{ number_format($reserva->calcularCafeDiario(), 2, ',', '.') }}</li>
        <li>Total: R$ {{ number_format($reserva->calcularTotal(), 2, ',', '.') }}</li>
    </ul>
    <h3>Hóspedes</h3>
    <ul>
        @foreach ($reserva->getHospedes() as $hospede)
            <li>{{ $hospede->getNome() }} | CPF {{ $hospede->getCpfMascarado() }} | {{ $hospede->getIdade() }} anos</li>
        @endforeach
    </ul>
    <p><a href="{{ route('reservas.index') }}">Voltar para as reservas</a></p>
@endsection
