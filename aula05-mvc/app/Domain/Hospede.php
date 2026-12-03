<?php

declare(strict_types=1);

namespace App\Domain;

class Hospede
{
    private const IDADE_MAXIMA = 120;
    private const MAIORIDADE = 18;

    private string $nome;
    private string $cpf;
    private int $idade;

    public function __construct(string $nome, string $cpf, int $idade)
    {
        $nome = trim($nome);
        if ($nome === '') {
            throw new \Exception('O nome do hóspede não pode ficar vazio.');
        }

        $cpf = preg_replace('/\D/', '', $cpf);
        if (strlen($cpf) !== 11) {
            throw new \Exception("O CPF de {$nome} precisa ter 11 dígitos.");
        }

        if ($idade < 0 || $idade > self::IDADE_MAXIMA) {
            throw new \Exception("A idade de {$nome} precisa estar entre 0 e " . self::IDADE_MAXIMA . ' anos.');
        }

        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->idade = $idade;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCpf(): string
    {
        return $this->cpf;
    }

    public function getCpfMascarado(): string
    {
        return '***.' . substr($this->cpf, 3, 3) . '.' . substr($this->cpf, 6, 3) . '-**';
    }

    public function getIdade(): int
    {
        return $this->idade;
    }

    public function ehMaiorDeIdade(): bool
    {
        return $this->idade >= self::MAIORIDADE;
    }

    public function paraArray(): array
    {
        return [
            'nome' => $this->nome,
            'cpf' => $this->cpf,
            'idade' => $this->idade,
        ];
    }

}
