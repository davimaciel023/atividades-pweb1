<?php

declare(strict_types=1);

namespace App\Domain\Pousada;

class QuartoDuplo extends Quarto
{
    public function tipo(): string
    {
        return 'duplo';
    }

    // Taxa de limpeza fixa de R$ 30,00 por estadia.
    public function calcularPreco(int $noites): float
    {
        $this->validarNoites($noites);

        return $this->getDiaria() * $noites + 30.0;
    }
}
