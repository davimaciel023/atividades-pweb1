<?php

declare(strict_types=1);

require_once __DIR__ . '/Quarto.php';

class Suite extends Quarto
{
    private const ACRESCIMO_HIDROMASSAGEM = 80.0;
    private const TAXA_SERVICO = 0.10;

    private bool $hidromassagem;

    public function __construct(int $numero, float $diariaBase, bool $hidromassagem)
    {
        parent::__construct($numero, $diariaBase, 3);
        $this->hidromassagem = $hidromassagem;
    }

    public function temHidromassagem(): bool
    {
        return $this->hidromassagem;
    }

    public function getTipo(): string
    {
        return 'Suíte';
    }

    public function calcularDiaria(): float
    {
        $valor = $this->diariaBase;
        if ($this->hidromassagem) {
            $valor += self::ACRESCIMO_HIDROMASSAGEM;
        }
        return round($valor * (1 + self::TAXA_SERVICO), 2);
    }

    public function descrever(): string
    {
        $extra = $this->hidromassagem ? 'com hidromassagem' : 'sem hidromassagem';
        return "Suíte {$this->numero}: cama de casal e de solteiro, {$extra}, taxa de serviço de 10%";
    }

    public function paraArray(): array
    {
        $dados = parent::paraArray();
        $dados['hidromassagem'] = $this->hidromassagem;
        return $dados;
    }
}
