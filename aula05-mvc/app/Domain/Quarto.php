<?php

declare(strict_types=1);

namespace App\Domain;

abstract class Quarto
{
    protected int $numero;
    protected float $diariaBase;
    protected int $capacidade;

    public function __construct(int $numero, float $diariaBase, int $capacidade)
    {
        if ($numero <= 0) {
            throw new \Exception('O número do quarto precisa ser maior que zero.');
        }
        if ($diariaBase <= 0) {
            throw new \Exception("A diária do quarto {$numero} precisa ser maior que zero.");
        }
        if ($capacidade <= 0) {
            throw new \Exception("A capacidade do quarto {$numero} precisa ser maior que zero.");
        }

        $this->numero = $numero;
        $this->diariaBase = $diariaBase;
        $this->capacidade = $capacidade;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getDiariaBase(): float
    {
        return $this->diariaBase;
    }

    public function getCapacidade(): int
    {
        return $this->capacidade;
    }

    abstract public function getTipo(): string;

    public function calcularDiaria(): float
    {
        return $this->diariaBase;
    }

    public function descrever(): string
    {
        return "Quarto {$this->numero} para {$this->capacidade} pessoa(s)";
    }

    public function paraArray(): array
    {
        return [
            'numero' => $this->numero,
            'tipo' => $this->getTipo(),
            'capacidade' => $this->capacidade,
            'diariaBase' => $this->diariaBase,
            'diaria' => $this->calcularDiaria(),
            'descricao' => $this->descrever(),
        ];
    }
}
