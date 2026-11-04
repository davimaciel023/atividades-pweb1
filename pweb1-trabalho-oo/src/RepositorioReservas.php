<?php

declare(strict_types=1);

require_once __DIR__ . '/Pousada.php';
require_once __DIR__ . '/Reserva.php';
require_once __DIR__ . '/Hospede.php';

class RepositorioReservas
{
    private string $arquivo;

    public function __construct(string $arquivo)
    {
        $this->arquivo = $arquivo;
    }

    public function existe(): bool
    {
        return file_exists($this->arquivo);
    }

    public function salvar(Pousada $pousada): void
    {
        $dados = [];
        foreach ($pousada->getReservas() as $reserva) {
            $dados[] = $reserva->paraArray();
        }

        $json = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        $pasta = dirname($this->arquivo);
        if (!is_dir($pasta)) {
            mkdir($pasta, 0777, true);
        }

        if (file_put_contents($this->arquivo, $json) === false) {
            throw new Exception('Não foi possível salvar as reservas no arquivo.');
        }
    }

    public function carregar(Pousada $pousada): void
    {
        if (!$this->existe()) {
            return;
        }

        $dados = json_decode((string) file_get_contents($this->arquivo), true);
        if (!is_array($dados)) {
            throw new Exception('O arquivo de reservas está corrompido.');
        }

        foreach ($dados as $item) {
            $numeroQuarto = (int) ($item['quarto']['numero'] ?? 0);
            $quarto = $pousada->buscarQuarto($numeroQuarto);
            if ($quarto === null) {
                throw new Exception("O arquivo cita o quarto {$numeroQuarto}, que não existe.");
            }

            $reserva = new Reserva(
                (int) ($item['codigo'] ?? 0),
                $quarto,
                (string) ($item['dataEntrada'] ?? ''),
                (int) ($item['diarias'] ?? 0)
            );

            foreach ($item['hospedes'] ?? [] as $h) {
                $reserva->adicionarHospede(new Hospede(
                    (string) ($h['nome'] ?? ''),
                    (string) ($h['cpf'] ?? ''),
                    (int) ($h['idade'] ?? -1)
                ));
            }

            $pousada->adicionarReserva($reserva);
        }
    }
}
