<?php

declare(strict_types=1);

require_once __DIR__ . '/Quarto.php';
require_once __DIR__ . '/Reserva.php';

class Pousada
{
    private string $nome;
    private string $cidade;
    private array $quartos = [];
    private array $reservas = [];

    public function __construct(string $nome, string $cidade)
    {
        if (trim($nome) === '') {
            throw new Exception('O nome da pousada não pode ficar vazio.');
        }
        $this->nome = trim($nome);
        $this->cidade = trim($cidade);
    }

    public function adicionarQuarto(Quarto $quarto): void
    {
        if ($this->buscarQuarto($quarto->getNumero()) !== null) {
            throw new Exception("Já existe um quarto com o número {$quarto->getNumero()}.");
        }
        $this->quartos[] = $quarto;
    }

    public function adicionarReserva(Reserva $reserva): void
    {
        if ($this->buscarQuarto($reserva->getQuarto()->getNumero()) === null) {
            throw new Exception("O quarto {$reserva->getQuarto()->getNumero()} não pertence a esta pousada.");
        }

        if ($reserva->contarHospedes() === 0) {
            throw new Exception('A reserva precisa ter pelo menos um hóspede.');
        }

        if ($this->buscarReserva($reserva->getCodigo()) !== null) {
            throw new Exception("Já existe uma reserva com o código {$reserva->getCodigo()}.");
        }

        foreach ($this->reservas as $existente) {
            if ($existente->conflitaCom($reserva)) {
                throw new Exception(
                    "O quarto {$reserva->getQuarto()->getNumero()} já está reservado de "
                    . $existente->getDataEntrada()->format('d/m/Y') . ' a '
                    . $existente->getDataSaida()->format('d/m/Y')
                    . " (reserva #{$existente->getCodigo()})."
                );
            }
        }

        $this->reservas[] = $reserva;
    }

    public function buscarQuarto(int $numero): ?Quarto
    {
        foreach ($this->quartos as $quarto) {
            if ($quarto->getNumero() === $numero) {
                return $quarto;
            }
        }
        return null;
    }

    public function buscarReserva(int $codigo): ?Reserva
    {
        foreach ($this->reservas as $reserva) {
            if ($reserva->getCodigo() === $codigo) {
                return $reserva;
            }
        }
        return null;
    }

    public function proximoCodigo(): int
    {
        $maior = 0;
        foreach ($this->reservas as $reserva) {
            if ($reserva->getCodigo() > $maior) {
                $maior = $reserva->getCodigo();
            }
        }
        return $maior + 1;
    }

    public function calcularFaturamento(): float
    {
        $total = 0.0;
        foreach ($this->reservas as $reserva) {
            $total += $reserva->calcularTotal();
        }
        return round($total, 2);
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCidade(): string
    {
        return $this->cidade;
    }

    public function getQuartos(): array
    {
        return $this->quartos;
    }

    public function getReservas(): array
    {
        return $this->reservas;
    }

    public function paraArray(): array
    {
        $quartos = [];
        foreach ($this->quartos as $quarto) {
            $quartos[] = $quarto->paraArray();
        }

        $reservas = [];
        foreach ($this->reservas as $reserva) {
            $reservas[] = $reserva->paraArray();
        }

        return [
            'nome' => $this->nome,
            'cidade' => $this->cidade,
            'quartos' => $quartos,
            'reservas' => $reservas,
            'faturamento' => $this->calcularFaturamento(),
        ];
    }
}
