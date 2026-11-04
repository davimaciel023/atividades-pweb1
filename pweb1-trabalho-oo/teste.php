<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Quarto.php';
require_once __DIR__ . '/src/QuartoSimples.php';
require_once __DIR__ . '/src/QuartoDuplo.php';
require_once __DIR__ . '/src/Suite.php';
require_once __DIR__ . '/src/Hospede.php';
require_once __DIR__ . '/src/Reserva.php';
require_once __DIR__ . '/src/Pousada.php';
require_once __DIR__ . '/src/RepositorioReservas.php';

echo "=== Teste 1: criar os quartos (herança) ===\n";
$simples = new QuartoSimples(101, 120.0);
$duplo = new QuartoDuplo(202, 180.0, true);
$suite = new Suite(301, 300.0, true);
echo "OK, criados: {$simples->getTipo()} {$simples->getNumero()}, {$duplo->getTipo()} {$duplo->getNumero()}, {$suite->getTipo()} {$suite->getNumero()}\n";
echo "Capacidades: simples={$simples->getCapacidade()}, duplo={$duplo->getCapacidade()}, suíte={$suite->getCapacidade()}\n";

echo "\n=== Teste 2: polimorfismo (o mesmo método, cada quarto do seu jeito) ===\n";
$quartos = [$simples, $duplo, $suite];
foreach ($quartos as $quarto) {
    echo '- ' . $quarto->descrever() . ' => diária R$ ' . number_format($quarto->calcularDiaria(), 2, ',', '.') . "\n";
}

echo "\n=== Teste 3: quarto com diária zero ===\n";
try {
    new QuartoSimples(102, 0.0);
    echo "ERRO: a diária zero foi aceita\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 4: hóspede válido (CPF com pontuação) ===\n";
$maria = new Hospede('Maria Souza', '123.456.789-01', 34);
echo "OK, criado: {$maria->getNome()}, CPF guardado {$maria->getCpf()}, exibido {$maria->getCpfMascarado()}\n";

echo "\n=== Teste 5: hóspede com CPF de 9 dígitos ===\n";
try {
    new Hospede('José', '123.456.789', 30);
    echo "ERRO: o CPF curto foi aceito\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 6: hóspede com idade negativa ===\n";
try {
    new Hospede('José', '11122233344', -3);
    echo "ERRO: a idade negativa foi aceita\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 7: hóspede sem nome ===\n";
try {
    new Hospede('   ', '11122233344', 20);
    echo "ERRO: o nome vazio foi aceito\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 8: reserva com 0 diárias ===\n";
try {
    new Reserva(1, $duplo, '2026-11-20', 0);
    echo "ERRO: a reserva com 0 diárias foi aceita\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 9: reserva com 31 diárias ===\n";
try {
    new Reserva(1, $duplo, '2026-11-20', 31);
    echo "ERRO: a reserva com 31 diárias foi aceita\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 10: reserva com data inexistente (31/02) ===\n";
try {
    new Reserva(1, $duplo, '2026-02-31', 2);
    echo "ERRO: a data 31/02 foi aceita\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 11: primeiro hóspede menor de idade ===\n";
$reservaSimples = new Reserva(1, $simples, '2026-11-10', 2);
try {
    $reservaSimples->adicionarHospede(new Hospede('Lucas', '99988877766', 15));
    echo "ERRO: o responsável menor de idade foi aceito\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 12: capacidade do quarto simples (1 pessoa) ===\n";
$reservaSimples->adicionarHospede(new Hospede('Carlos Alves', '678.901.234-56', 28));
echo "OK, aceito: Carlos Alves no quarto simples\n";
try {
    $reservaSimples->adicionarHospede(new Hospede('Paula Alves', '11122233344', 27));
    echo "ERRO: o segundo hóspede no quarto simples foi aceito\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 13: o mesmo CPF duas vezes na reserva ===\n";
$reservaDupla = new Reserva(2, $duplo, '2026-11-20', 3);
$reservaDupla->adicionarHospede($maria);
try {
    $reservaDupla->adicionarHospede(new Hospede('Maria S.', '12345678901', 34));
    echo "ERRO: o CPF repetido foi aceito\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}
$reservaDupla->adicionarHospede(new Hospede('João Souza', '234.567.890-12', 36));
echo "OK, aceito: João Souza. A reserva tem {$reservaDupla->contarHospedes()} hóspedes\n";

echo "\n=== Teste 14: cálculo do total (composição) ===\n";
echo 'Reserva 2: (210,00 + 50,00) x 3 = esperado 780,00, calculado '
    . number_format($reservaDupla->calcularTotal(), 2, ',', '.') . "\n";

$reservaSuite = new Reserva(3, $suite, '2026-12-26', 2);
$reservaSuite->adicionarHospede(new Hospede('Ana Lima', '345.678.901-23', 40));
$reservaSuite->adicionarHospede(new Hospede('Pedro Lima', '456.789.012-34', 42));
$reservaSuite->adicionarHospede(new Hospede('Bia Lima', '567.890.123-45', 4));
echo 'Reserva 3: café por dia com uma criança de 4 anos = esperado 50,00, calculado '
    . number_format($reservaSuite->calcularCafeDiario(), 2, ',', '.') . "\n";
echo 'Reserva 3: (418,00 + 50,00) x 2 = esperado 936,00, calculado '
    . number_format($reservaSuite->calcularTotal(), 2, ',', '.') . "\n";

echo "\n=== Teste 15: pousada com dois quartos de mesmo número ===\n";
$pousada = new Pousada('Pousada Serra Verde', 'Boa Viagem - CE');
$pousada->adicionarQuarto($simples);
$pousada->adicionarQuarto($duplo);
$pousada->adicionarQuarto($suite);
try {
    $pousada->adicionarQuarto(new QuartoDuplo(202, 150.0, false));
    echo "ERRO: o quarto 202 repetido foi aceito\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 16: reserva sem nenhum hóspede ===\n";
try {
    $pousada->adicionarReserva(new Reserva(9, $duplo, '2027-01-10', 2));
    echo "ERRO: a reserva vazia foi aceita\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 17: duas reservas do mesmo quarto no mesmo período ===\n";
$pousada->adicionarReserva($reservaDupla);
echo "OK, aceita: reserva #2 no quarto 202 de 20/11 a 23/11\n";
$conflito = new Reserva(4, $duplo, '2026-11-22', 2);
$conflito->adicionarHospede(new Hospede('Rita Melo', '22233344455', 50));
try {
    $pousada->adicionarReserva($conflito);
    echo "ERRO: a reserva em conflito foi aceita\n";
} catch (Exception $e) {
    echo "OK, recusado: {$e->getMessage()}\n";
}

echo "\n=== Teste 18: entrada no mesmo dia da saída da outra reserva ===\n";
$depois = new Reserva(4, $duplo, '2026-11-23', 2);
$depois->adicionarHospede(new Hospede('Rita Melo', '22233344455', 50));
$pousada->adicionarReserva($depois);
echo "OK, aceita: reserva #4 no quarto 202 a partir de 23/11\n";

$pousada->adicionarReserva($reservaSimples);
$pousada->adicionarReserva($reservaSuite);
echo 'Faturamento previsto da pousada: R$ ' . number_format($pousada->calcularFaturamento(), 2, ',', '.') . "\n";
echo "Próximo código de reserva: {$pousada->proximoCodigo()}\n";

echo "\n=== Teste 19: paraArray() e json_encode (o que a rota JSON mostra) ===\n";
echo json_encode($reservaSimples->paraArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

echo "\n=== Teste 20: bônus, salvar e carregar as reservas em JSON ===\n";
$arquivo = sys_get_temp_dir() . '/teste-pousada-reservas.json';
$repositorio = new RepositorioReservas($arquivo);
$repositorio->salvar($pousada);
echo 'OK, salvas ' . count($pousada->getReservas()) . " reservas no arquivo\n";

$outraPousada = new Pousada('Pousada Serra Verde', 'Boa Viagem - CE');
$outraPousada->adicionarQuarto(new QuartoSimples(101, 120.0));
$outraPousada->adicionarQuarto(new QuartoDuplo(202, 180.0, true));
$outraPousada->adicionarQuarto(new Suite(301, 300.0, true));
$repositorio->carregar($outraPousada);
echo 'OK, carregadas ' . count($outraPousada->getReservas()) . ' reservas; faturamento R$ '
    . number_format($outraPousada->calcularFaturamento(), 2, ',', '.') . "\n";
unlink($arquivo);

echo "\nFim dos testes.\n";
