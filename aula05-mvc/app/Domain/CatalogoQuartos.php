<?php

declare(strict_types=1);

namespace App\Domain;

class CatalogoQuartos
{
    /** @return Quarto[] */
    public static function base(): array
    {
        return [
            new QuartoSimples(1, 150.0),
            new QuartoDuplo(2, 220.0, true),
            new Suite(3, 380.0, true),
            new QuartoDuplo(4, 180.0, false),
        ];
    }

    /**
     * Os cadastros vêm da sessão em forma de array (a sessão grava JSON),
     * por isso são reconstruídos como objetos Quarto aqui.
     *
     * @param array[] $cadastrados
     * @return Quarto[]
     */
    public static function todos(array $cadastrados = []): array
    {
        $quartos = self::base();
        foreach ($cadastrados as $dados) {
            $quartos[] = self::criar($dados);
        }
        return $quartos;
    }

    /** @param array{tipo: string, numero: int, diaria: float, extra: bool} $dados */
    public static function criar(array $dados): Quarto
    {
        $numero = (int) $dados['numero'];
        $diaria = (float) $dados['diaria'];
        $extra = (bool) $dados['extra'];

        return match ($dados['tipo']) {
            'simples' => new QuartoSimples($numero, $diaria),
            'duplo' => new QuartoDuplo($numero, $diaria, $extra),
            'suite' => new Suite($numero, $diaria, $extra),
        };
    }

    /** @param Quarto[] $quartos */
    public static function porNumero(array $quartos, int $numero): ?Quarto
    {
        foreach ($quartos as $quarto) {
            if ($quarto->getNumero() === $numero) {
                return $quarto;
            }
        }
        return null;
    }
}
