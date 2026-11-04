<?php

declare(strict_types=1);

require_once __DIR__ . '/Quarto.php';

class QuartoDuplo extends Quarto
{
    private const ACRESCIMO_VISTA = 30.0;

    private bool $vistaParaSerra;

    public function __construct(int $numero, float $diariaBase, bool $vistaParaSerra)
    {
        parent::__construct($numero, $diariaBase, 2);
        $this->vistaParaSerra = $vistaParaSerra;
    }

    public function temVistaParaSerra(): bool
    {
        return $this->vistaParaSerra;
    }

    public function getTipo(): string
    {
        return 'Duplo';
    }

    public function calcularDiaria(): float
    {
        if ($this->vistaParaSerra) {
            return $this->diariaBase + self::ACRESCIMO_VISTA;
        }
        return $this->diariaBase;
    }

    public function descrever(): string
    {
        $vista = $this->vistaParaSerra ? 'com vista para a serra' : 'sem vista';
        return "Quarto duplo {$this->numero}: cama de casal, {$vista}";
    }

    public function paraArray(): array
    {
        $dados = parent::paraArray();
        $dados['vistaParaSerra'] = $this->vistaParaSerra;
        return $dados;
    }
}
