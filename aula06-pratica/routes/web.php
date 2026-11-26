<?php

use App\Http\Controllers\CardapioController;
use App\Http\Controllers\InscricaoController;
use App\Http\Controllers\ProdutoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/quem-somos', function () {
    return view('sobre');
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

Route::get('/feira', function () {
    return view('feira');
})->name('feira');

Route::get('/produtos', [ProdutoController::class, 'index'])->name('produtos.index');

Route::get('/produtos/{id}', [ProdutoController::class, 'show'])
    ->whereNumber('id')
    ->name('produtos.show');

Route::get('/meu-nome', function () {
    return 'Meu nome é Davi Maciel e estudo ADS no IFCE.';
});

Route::get('/cartao', function () {
    return '<h2>Davi Maciel</h2><p>4º semestre de ADS</p><ul><li>Programação</li><li>Música</li><li>Jogos</li></ul>';
});

Route::get('/perfil-json', function () {
    return [
        'nome' => 'Davi Maciel',
        'semestre' => 4,
        'media' => 8.5,
        'bolsista' => false,
        'disciplinas' => ['Programação Web I', 'Banco de Dados', 'Engenharia de Software'],
        'endereco' => ['cidade' => 'Boa Viagem', 'uf' => 'CE'],
    ];
});

Route::get('/perfil-criado', function () {
    return response()->json([
        'nome' => 'Davi Maciel',
        'semestre' => 4,
        'media' => 8.5,
        'bolsista' => false,
        'disciplinas' => ['Programação Web I', 'Banco de Dados', 'Engenharia de Software'],
        'endereco' => ['cidade' => 'Boa Viagem', 'uf' => 'CE'],
    ], 201);
});

Route::get('/tabuada/{numero}', function ($numero) {
    $saida = '';
    for ($i = 1; $i <= 10; $i++) {
        $saida .= $numero . ' x ' . $i . ' = ' . ($numero * $i) . '<br>';
    }
    return $saida;
})->whereNumber('numero');

Route::get('/idade/{ano}', function ($ano) {
    $anoAtual = date('Y');
    $idade = $anoAtual - $ano;
    return "Quem nasceu em {$ano} tem ou vai fazer {$idade} anos em {$anoAtual}.";
})->whereNumber('ano');

Route::get('/boas-vindas-turma/{turma?}', function ($turma = 'ADS') {
    return "Bem-vinda, turma de {$turma}!";
});

Route::get('/admin', function () {
    return response('Área restrita', 403);
});

Route::get('/em-breve', function () {
    return response('Página em construção', 503);
});

Route::redirect('/loja', '/feira');

Route::permanentRedirect('/produtos-antigos', '/produtos');

Route::get('/cardapio-do-dia', [CardapioController::class, 'index'])->name('cardapio');

Route::get('/produtos/categoria/{categoria}', [ProdutoController::class, 'categoria'])->whereAlpha('categoria')->name('produtos.categoria');

Route::get('/produtos/{id}/json', [ProdutoController::class, 'showJson'])->whereNumber('id')->name('produtos.show-json');

Route::get('/inscricao', [InscricaoController::class, 'create'])->name('inscricao.create');

Route::post('/inscricao', [InscricaoController::class, 'store'])->name('inscricao.store');

Route::fallback(function () {
    return response()->view('erro404', [], 404);
});
