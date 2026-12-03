<?php

namespace App\Http\Controllers;

use App\Domain\CatalogoQuartos;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuartoController extends Controller
{
    public function index(): View
    {
        return view('quartos.index', ['quartos' => $this->quartos()]);
    }

    public function create(): View
    {
        return view('quartos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'numero' => 'required|integer|min:1',
            'diaria' => 'required|numeric|min:0.01',
            'tipo' => 'required|in:simples,duplo,suite',
            'vista_para_serra' => 'nullable|boolean',
            'hidromassagem' => 'nullable|boolean',
        ]);

        $numero = (int) $dados['numero'];
        $diaria = (float) $dados['diaria'];

        if (CatalogoQuartos::porNumero($this->quartos(), $numero) !== null) {
            return back()->withInput()->withErrors(['numero' => "Já existe um quarto com o número {$numero}."]);
        }

        // A sessão grava JSON: guardamos os dados, não o objeto.
        $registro = [
            'tipo' => $dados['tipo'],
            'numero' => $numero,
            'diaria' => $diaria,
            'extra' => $dados['tipo'] === 'duplo'
                ? $request->boolean('vista_para_serra')
                : $request->boolean('hidromassagem'),
        ];
        CatalogoQuartos::criar($registro); // valida as regras do domínio antes de guardar

        session()->push('cadastrados', $registro);

        return redirect()->route('quartos.index')->with('sucesso', 'Cadastro realizado!');
    }

    /** Id = número do quarto (ex.: /quartos/1). */
    public function show(string $id): View
    {
        $quarto = ctype_digit($id) ? CatalogoQuartos::porNumero($this->quartos(), (int) $id) : null;

        if ($quarto === null) {
            abort(404);
        }

        return view('quartos.show', ['quarto' => $quarto]);
    }

    private function quartos(): array
    {
        return CatalogoQuartos::todos(session('cadastrados', []));
    }
}
