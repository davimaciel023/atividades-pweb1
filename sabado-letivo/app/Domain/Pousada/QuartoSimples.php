<?php

declare(strict_types=1);

namespace App\Domain\Pousada;

class QuartoSimples extends Quarto
{
    public function tipo(): string
    {
        return 'simples';
    }

    public function calcularPreco(int $noites): float
    {
        $this->validarNoites($noites);

        return $this->getDiaria() * $noites;
    }
}
