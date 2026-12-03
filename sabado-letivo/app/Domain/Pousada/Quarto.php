<?php

declare(strict_types=1);

namespace App\Domain\Pousada;

use InvalidArgumentException;

abstract class Quarto
{
    private string $nome;
    private float $diaria;

    public function __construct(string $nome, float $diaria)
    {
        if ($diaria <= 0) {
            throw new InvalidArgumentException('A diária deve ser maior que zero.');
        }
        $this->nome = $nome;
        $this->diaria = $diaria;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getDiaria(): float
    {
        return $this->diaria;
    }

    abstract public function tipo(): string;

    abstract public function calcularPreco(int $noites): float;

    public function paraArray(): array
    {
        return [
            'nome' => $this->nome,
            'tipo' => $this->tipo(),
            'diaria' => $this->diaria,
        ];
    }

    // Regra comum às filhas: não existe estadia de zero noite.
    protected function validarNoites(int $noites): void
    {
        if ($noites < 1) {
            throw new InvalidArgumentException('O número de noites deve ser pelo menos 1.');
        }
    }
}
