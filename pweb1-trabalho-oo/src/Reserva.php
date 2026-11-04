<?php

declare(strict_types=1);

require_once __DIR__ . '/Quarto.php';
require_once __DIR__ . '/Hospede.php';

class Reserva
{
    private const MAXIMO_DIARIAS = 30;
    private const CAFE_POR_HOSPEDE = 25.0;
    private const IDADE_CAFE_GRATIS = 5;

    private int $codigo;
    private Quarto $quarto;
    private DateTimeImmutable $dataEntrada;
    private int $diarias;
    private array $hospedes = [];

    public function __construct(int $codigo, Quarto $quarto, string $dataEntrada, int $diarias)
    {
        if ($codigo <= 0) {
            throw new Exception('O código da reserva precisa ser maior que zero.');
        }

        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $dataEntrada);
        if ($data === false || $data->format('Y-m-d') !== $dataEntrada) {
            throw new Exception('A data de entrada é inválida. Use o formato AAAA-MM-DD.');
        }

        if ($diarias < 1 || $diarias > self::MAXIMO_DIARIAS) {
            throw new Exception('A reserva precisa ter de 1 a ' . self::MAXIMO_DIARIAS . ' diárias.');
        }

        $this->codigo = $codigo;
        $this->quarto = $quarto;
        $this->dataEntrada = $data;
        $this->diarias = $diarias;
    }

    public function adicionarHospede(Hospede $hospede): void
    {
        if (count($this->hospedes) >= $this->quarto->getCapacidade()) {
            throw new Exception(
                "O quarto {$this->quarto->getNumero()} ({$this->quarto->getTipo()}) comporta no máximo "
                . "{$this->quarto->getCapacidade()} hóspede(s)."
            );
        }

        if (count($this->hospedes) === 0 && !$hospede->ehMaiorDeIdade()) {
            throw new Exception(
                "O primeiro hóspede é o responsável pela reserva e precisa ser maior de idade ({$hospede->getNome()} tem {$hospede->getIdade()} anos)."
            );
        }

        foreach ($this->hospedes as $existente) {
            if ($existente->getCpf() === $hospede->getCpf()) {
                throw new Exception("O CPF de {$hospede->getNome()} já está nesta reserva.");
            }
        }

        $this->hospedes[] = $hospede;
    }

    public function calcularCafeDiario(): float
    {
        $total = 0.0;
        foreach ($this->hospedes as $hospede) {
            if ($hospede->getIdade() > self::IDADE_CAFE_GRATIS) {
                $total += self::CAFE_POR_HOSPEDE;
            }
        }
        return $total;
    }

    public function calcularTotal(): float
    {
        $porDia = $this->quarto->calcularDiaria() + $this->calcularCafeDiario();
        return round($porDia * $this->diarias, 2);
    }

    public function conflitaCom(Reserva $outra): bool
    {
        if ($this->quarto->getNumero() !== $outra->getQuarto()->getNumero()) {
            return false;
        }
        return $this->dataEntrada < $outra->getDataSaida()
            && $outra->getDataEntrada() < $this->getDataSaida();
    }

    public function getCodigo(): int
    {
        return $this->codigo;
    }

    public function getQuarto(): Quarto
    {
        return $this->quarto;
    }

    public function getDataEntrada(): DateTimeImmutable
    {
        return $this->dataEntrada;
    }

    public function getDataSaida(): DateTimeImmutable
    {
        return $this->dataEntrada->modify("+{$this->diarias} days");
    }

    public function getDiarias(): int
    {
        return $this->diarias;
    }

    public function getHospedes(): array
    {
        return $this->hospedes;
    }

    public function contarHospedes(): int
    {
        return count($this->hospedes);
    }

    public function paraArray(): array
    {
        $hospedes = [];
        foreach ($this->hospedes as $hospede) {
            $hospedes[] = $hospede->paraArray();
        }

        return [
            'codigo' => $this->codigo,
            'quarto' => $this->quarto->paraArray(),
            'dataEntrada' => $this->dataEntrada->format('Y-m-d'),
            'dataSaida' => $this->getDataSaida()->format('Y-m-d'),
            'diarias' => $this->diarias,
            'hospedes' => $hospedes,
            'cafeDiario' => $this->calcularCafeDiario(),
            'total' => $this->calcularTotal(),
        ];
    }
}
