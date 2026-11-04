<?php

declare(strict_types=1);

require_once __DIR__ . '/Quarto.php';

class QuartoSimples extends Quarto
{
    public function __construct(int $numero, float $diariaBase)
    {
        parent::__construct($numero, $diariaBase, 1);
    }

    public function getTipo(): string
    {
        return 'Simples';
    }

    public function descrever(): string
    {
        return "Quarto simples {$this->numero}: uma cama de solteiro, ideal para quem viaja sozinho";
    }
}
