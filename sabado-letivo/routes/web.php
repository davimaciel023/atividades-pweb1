<?php

use App\Domain\Pousada\QuartoSimples;
use App\Http\Controllers\QuartoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Pousada Recanto do Sertão',
        'tema' => 'Tema 09: reservas de quartos da pousada',
    ]);
})->name('inicio');

Route::get('/sobre', function () {
    return 'Sistema de reservas de quartos da Pousada Recanto do Sertão, feito na disciplina de Programação Web I.';
});

Route::get('/status', function () {
    return [
        'sistema' => 'Pousada Recanto do Sertão',
        'tema' => 'Tema 09: reservas de quartos da pousada',
        'autor' => 'Davi Maciel',
        'versao' => '1.0',
    ];
});

Route::get('/simular/{noites}', function (int $noites) {
    $quarto = new QuartoSimples('Quarto Simples', 120.0);
    $total = number_format($quarto->calcularPreco($noites), 2, ',', '.');

    return "$noites noites no {$quarto->getNome()} custam R$ $total";
})->whereNumber('noites');

Route::get('/manutencao', function () {
    return response('Sistema em manutenção', 503);
});

Route::redirect('/inicio', '/');

Route::get('/quartos', [QuartoController::class, 'index'])->name('quartos.index');
Route::get('/quartos/novo', [QuartoController::class, 'create'])->name('quartos.create');
Route::post('/quartos', [QuartoController::class, 'store'])->name('quartos.store');
Route::get('/quartos/json', [QuartoController::class, 'json'])->name('quartos.json');
Route::get('/quartos/{indice}', [QuartoController::class, 'show'])->whereNumber('indice')->name('quartos.show');

// Sempre a última rota do arquivo.
Route::fallback(fn () => response()->view('nao-encontrada', [], 404));
