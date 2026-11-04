<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Quarto.php';
require_once __DIR__ . '/../src/QuartoSimples.php';
require_once __DIR__ . '/../src/QuartoDuplo.php';
require_once __DIR__ . '/../src/Suite.php';
require_once __DIR__ . '/../src/Hospede.php';
require_once __DIR__ . '/../src/Reserva.php';
require_once __DIR__ . '/../src/Pousada.php';
require_once __DIR__ . '/../src/RepositorioReservas.php';

function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function dinheiro(float $valor): string
{
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

$pousada = new Pousada('Pousada Serra Verde', 'Boa Viagem - CE');
$pousada->adicionarQuarto(new QuartoSimples(101, 120.0));
$pousada->adicionarQuarto(new QuartoSimples(102, 120.0));
$pousada->adicionarQuarto(new QuartoDuplo(201, 180.0, false));
$pousada->adicionarQuarto(new QuartoDuplo(202, 180.0, true));
$pousada->adicionarQuarto(new Suite(301, 300.0, true));

$repositorio = new RepositorioReservas(__DIR__ . '/../dados/reservas.json');
$erroDados = '';

try {
    if ($repositorio->existe()) {
        $repositorio->carregar($pousada);
    } else {
        $reserva = new Reserva(1, $pousada->buscarQuarto(202), '2026-11-20', 3);
        $reserva->adicionarHospede(new Hospede('Nagilla Maria', '123.456.789-01', 34));
        $reserva->adicionarHospede(new Hospede('João Souza', '234.567.890-12', 36));
        $pousada->adicionarReserva($reserva);

        $reserva = new Reserva(2, $pousada->buscarQuarto(301), '2026-12-26', 4);
        $reserva->adicionarHospede(new Hospede('Antônio Lima', '345.678.901-23', 40));
        $reserva->adicionarHospede(new Hospede('Pedro Lima', '456.789.012-34', 42));
        $reserva->adicionarHospede(new Hospede('Bento Lima', '567.890.123-45', 4));
        $pousada->adicionarReserva($reserva);

        $reserva = new Reserva(3, $pousada->buscarQuarto(101), '2026-11-10', 2);
        $reserva->adicionarHospede(new Hospede('Carlos Alves', '678.901.234-56', 28));
        $pousada->adicionarReserva($reserva);
    }
} catch (Exception $e) {
    $erroDados = $e->getMessage();
}

$pagina = $_GET['pagina'] ?? 'inicio';
if (!is_string($pagina)) {
    $pagina = '';
}

$erroFormulario = '';
$valores = [
    'quarto' => '',
    'entrada' => '',
    'diarias' => '1',
    'nome' => ['', '', ''],
    'cpf' => ['', '', ''],
    'idade' => ['', '', ''],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pagina === 'nova-reserva') {
    $valores['quarto'] = (string) ($_POST['quarto'] ?? '');
    $valores['entrada'] = (string) ($_POST['entrada'] ?? '');
    $valores['diarias'] = (string) ($_POST['diarias'] ?? '');
    for ($i = 0; $i < 3; $i++) {
        $valores['nome'][$i] = trim((string) ($_POST['nome'][$i] ?? ''));
        $valores['cpf'][$i] = trim((string) ($_POST['cpf'][$i] ?? ''));
        $valores['idade'][$i] = trim((string) ($_POST['idade'][$i] ?? ''));
    }

    try {
        $quarto = $pousada->buscarQuarto((int) $valores['quarto']);
        if ($quarto === null) {
            throw new Exception('Escolha um dos quartos da lista.');
        }

        $reserva = new Reserva(
            $pousada->proximoCodigo(),
            $quarto,
            $valores['entrada'],
            (int) $valores['diarias']
        );

        for ($i = 0; $i < 3; $i++) {
            if ($valores['nome'][$i] === '' && $valores['cpf'][$i] === '' && $valores['idade'][$i] === '') {
                continue;
            }
            if (!is_numeric($valores['idade'][$i])) {
                throw new Exception('Informe a idade do hóspede ' . ($i + 1) . '.');
            }
            $reserva->adicionarHospede(new Hospede(
                $valores['nome'][$i],
                $valores['cpf'][$i],
                (int) $valores['idade'][$i]
            ));
        }

        $pousada->adicionarReserva($reserva);
        $repositorio->salvar($pousada);

        header('Location: ?pagina=reserva&codigo=' . $reserva->getCodigo() . '&criada=1', true, 303);
        exit;
    } catch (Exception $e) {
        http_response_code(400);
        $erroFormulario = $e->getMessage();
    }
}

if (($_GET['formato'] ?? '') === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($pousada->paraArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

$menu = [
    'inicio' => 'Início',
    'quartos' => 'Quartos',
    'reservas' => 'Reservas',
    'nova-reserva' => 'Nova reserva',
];
$titulos = $menu + ['reserva' => 'Detalhe da reserva'];

$reservaAtual = null;
$reservaCriada = isset($_GET['criada']);

if (!array_key_exists($pagina, $titulos)) {
    http_response_code(404);
    $pagina = '404';
} elseif ($pagina === 'reserva') {
    $reservaAtual = $pousada->buscarReserva((int) ($_GET['codigo'] ?? 0));
    if ($reservaAtual === null) {
        http_response_code(404);
        $pagina = '404';
    }
}

$titulo = $titulos[$pagina] ?? 'Página não encontrada';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> | <?= e($pousada->getNome()) ?></title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <header class="topo">
    <div class="topo-conteudo">
      <a class="marca" href="?pagina=inicio">
        <span class="marca-nome"><?= e($pousada->getNome()) ?></span>
        <span class="marca-cidade"><?= e($pousada->getCidade()) ?></span>
      </a>
      <nav class="menu">
        <?php foreach ($menu as $chave => $rotulo): ?>
          <a href="?pagina=<?= e($chave) ?>" class="<?= $chave === $pagina ? 'ativo' : '' ?>"><?= e($rotulo) ?></a>
        <?php endforeach; ?>
        <a href="?formato=json">JSON</a>
      </nav>
    </div>
  </header>

  <main class="conteudo">
    <?php if ($erroDados !== ''): ?>
      <p class="alerta alerta-erro">Problema ao carregar as reservas: <?= e($erroDados) ?></p>
    <?php endif; ?>

    <?php if ($pagina === 'inicio'): ?>
      <h1>Bem-vindo à <?= e($pousada->getNome()) ?></h1>
      <p class="subtitulo">Controle de quartos e reservas da pousada, no sertão central do Ceará.</p>

      <div class="cartoes">
        <div class="cartao">
          <span class="cartao-numero"><?= e((string) count($pousada->getQuartos())) ?></span>
          <span class="cartao-rotulo">quartos</span>
        </div>
        <div class="cartao">
          <span class="cartao-numero"><?= e((string) count($pousada->getReservas())) ?></span>
          <span class="cartao-rotulo">reservas</span>
        </div>
        <div class="cartao">
          <span class="cartao-numero"><?= e(dinheiro($pousada->calcularFaturamento())) ?></span>
          <span class="cartao-rotulo">faturamento previsto</span>
        </div>
      </div>

      <h2>Regras da casa</h2>
      <ul class="lista-regras">
        <li>Cada quarto recebe no máximo a sua capacidade: simples 1, duplo 2, suíte 3.</li>
        <li>O primeiro hóspede é o responsável e precisa ser maior de idade.</li>
        <li>Uma reserva tem de 1 a 30 diárias.</li>
        <li>O mesmo quarto não pode ter duas reservas no mesmo período.</li>
        <li>Café da manhã: <?= e(dinheiro(25.0)) ?> por hóspede por dia; crianças até 5 anos não pagam.</li>
      </ul>

      <p><a class="botao" href="?pagina=nova-reserva">Fazer uma reserva</a></p>

    <?php elseif ($pagina === 'quartos'): ?>
      <h1>Quartos</h1>
      <p class="subtitulo">Cada tipo de quarto calcula a diária do seu jeito.</p>

      <div class="grade-quartos">
        <?php foreach ($pousada->getQuartos() as $quarto): ?>
          <article class="quarto">
            <span class="etiqueta etiqueta-<?= e(strtolower(get_class($quarto))) ?>"><?= e($quarto->getTipo()) ?></span>
            <h2>Quarto <?= e((string) $quarto->getNumero()) ?></h2>
            <p><?= e($quarto->descrever()) ?></p>
            <dl>
              <dt>Capacidade</dt><dd><?= e((string) $quarto->getCapacidade()) ?> pessoa(s)</dd>
              <dt>Diária base</dt><dd><?= e(dinheiro($quarto->getDiariaBase())) ?></dd>
              <dt>Diária final</dt><dd class="destaque"><?= e(dinheiro($quarto->calcularDiaria())) ?></dd>
            </dl>
          </article>
        <?php endforeach; ?>
      </div>

    <?php elseif ($pagina === 'reservas'): ?>
      <h1>Reservas</h1>

      <?php if (count($pousada->getReservas()) === 0): ?>
        <p>Nenhuma reserva cadastrada.</p>
      <?php else: ?>
        <div class="tabela-rolagem">
          <table>
            <thead>
              <tr>
                <th>#</th><th>Quarto</th><th>Responsável</th><th>Entrada</th><th>Saída</th>
                <th>Hóspedes</th><th>Total</th><th></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pousada->getReservas() as $reserva): ?>
                <tr>
                  <td><?= e((string) $reserva->getCodigo()) ?></td>
                  <td><?= e((string) $reserva->getQuarto()->getNumero()) ?> (<?= e($reserva->getQuarto()->getTipo()) ?>)</td>
                  <td><?= e($reserva->getHospedes()[0]->getNome()) ?></td>
                  <td><?= e($reserva->getDataEntrada()->format('d/m/Y')) ?></td>
                  <td><?= e($reserva->getDataSaida()->format('d/m/Y')) ?></td>
                  <td><?= e((string) $reserva->contarHospedes()) ?></td>
                  <td><?= e(dinheiro($reserva->calcularTotal())) ?></td>
                  <td><a href="?pagina=reserva&amp;codigo=<?= e((string) $reserva->getCodigo()) ?>">Ver</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>

    <?php elseif ($pagina === 'reserva'): ?>
      <?php if ($reservaCriada): ?>
        <p class="alerta alerta-sucesso">Reserva criada com sucesso!</p>
      <?php endif; ?>

      <h1>Reserva #<?= e((string) $reservaAtual->getCodigo()) ?></h1>
      <p class="subtitulo"><?= e($reservaAtual->getQuarto()->descrever()) ?></p>

      <dl class="resumo">
        <dt>Entrada</dt><dd><?= e($reservaAtual->getDataEntrada()->format('d/m/Y')) ?></dd>
        <dt>Saída</dt><dd><?= e($reservaAtual->getDataSaida()->format('d/m/Y')) ?></dd>
        <dt>Diárias</dt><dd><?= e((string) $reservaAtual->getDiarias()) ?></dd>
        <dt>Diária do quarto</dt><dd><?= e(dinheiro($reservaAtual->getQuarto()->calcularDiaria())) ?></dd>
        <dt>Café da manhã por dia</dt><dd><?= e(dinheiro($reservaAtual->calcularCafeDiario())) ?></dd>
        <dt>Total</dt><dd class="destaque"><?= e(dinheiro($reservaAtual->calcularTotal())) ?></dd>
      </dl>

      <h2>Hóspedes</h2>
      <div class="tabela-rolagem">
        <table>
          <thead><tr><th>Nome</th><th>CPF</th><th>Idade</th></tr></thead>
          <tbody>
            <?php foreach ($reservaAtual->getHospedes() as $hospede): ?>
              <tr>
                <td><?= e($hospede->getNome()) ?></td>
                <td><?= e($hospede->getCpfMascarado()) ?></td>
                <td><?= e((string) $hospede->getIdade()) ?> anos</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <p><a href="?pagina=reservas">&larr; Voltar para as reservas</a></p>

    <?php elseif ($pagina === 'nova-reserva'): ?>
      <h1>Nova reserva</h1>
      <p class="subtitulo">O primeiro hóspede é o responsável. Deixe em branco as linhas que não usar.</p>

      <?php if ($erroFormulario !== ''): ?>
        <p class="alerta alerta-erro"><strong>Reserva recusada:</strong> <?= e($erroFormulario) ?></p>
      <?php endif; ?>

      <form method="post" action="?pagina=nova-reserva" class="formulario">
        <div class="campos">
          <label>
            Quarto
            <select name="quarto" required>
              <option value="">Escolha...</option>
              <?php foreach ($pousada->getQuartos() as $quarto): ?>
                <option value="<?= e((string) $quarto->getNumero()) ?>"
                  <?= $valores['quarto'] === (string) $quarto->getNumero() ? 'selected' : '' ?>>
                  <?= e($quarto->getNumero() . ' - ' . $quarto->getTipo() . ' - até ' . $quarto->getCapacidade() . ' pessoa(s) - ' . dinheiro($quarto->calcularDiaria())) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>
            Data de entrada
            <input type="date" name="entrada" value="<?= e($valores['entrada']) ?>" required>
          </label>

          <label>
            Diárias
            <input type="number" name="diarias" value="<?= e($valores['diarias']) ?>" required>
          </label>
        </div>

        <fieldset>
          <legend>Hóspedes</legend>
          <?php for ($i = 0; $i < 3; $i++): ?>
            <div class="linha-hospede">
              <span class="linha-numero"><?= e((string) ($i + 1)) ?></span>
              <input type="text" name="nome[]" placeholder="Nome" value="<?= e($valores['nome'][$i]) ?>" <?= $i === 0 ? 'required' : '' ?>>
              <input type="text" name="cpf[]" placeholder="CPF" value="<?= e($valores['cpf'][$i]) ?>" <?= $i === 0 ? 'required' : '' ?>>
              <input type="number" name="idade[]" placeholder="Idade" value="<?= e($valores['idade'][$i]) ?>" <?= $i === 0 ? 'required' : '' ?>>
            </div>
          <?php endfor; ?>
        </fieldset>

        <button type="submit" class="botao">Reservar</button>
      </form>

    <?php else: ?>
      <h1>Página não encontrada</h1>
      <p>O endereço pedido não existe (erro 404).</p>
      <p><a class="botao" href="?pagina=inicio">Voltar para o início</a></p>
    <?php endif; ?>
  </main>

  <footer class="rodape">
    <?= e($pousada->getNome()) ?> &middot; Programação Web I &middot; IFCE Campus Boa Viagem
  </footer>
</body>
</html>
