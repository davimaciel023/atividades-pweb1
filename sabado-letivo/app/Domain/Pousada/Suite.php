<?php

declare(strict_types=1);

namespace App\Domain\Pousada;

class Suite extends Quarto
{
    public function tipo(): string
    {
        return 'suíte';
    }

    // Taxa de serviço de 10% sobre o total.
    public function calcularPreco(int $noites): float
    {
        $this->validarNoites($noites);

        return $this->getDiaria() * $noites * 1.10;
    }
}
