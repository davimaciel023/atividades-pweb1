<?php

namespace App\Http\Controllers;

use App\Domain\Pousada\Quarto;
use App\Domain\Pousada\QuartoDuplo;
use App\Domain\Pousada\QuartoSimples;
use App\Domain\Pousada\Suite;
use Illuminate\Http\Request;
use InvalidArgumentException;

class QuartoController extends Controller
{
    // Cria o objeto do quarto certo a partir de um array de dados.
    // É usado aqui e no cadastro (store).
    private function criar(array $dados): Quarto
    {
        return match ($dados['tipo']) {
            'simples' => new QuartoSimples($dados['nome'], (float) $dados['diaria']),
            'duplo' => new QuartoDuplo($dados['nome'], (float) $dados['diaria']),
            'suite' => new Suite($dados['nome'], (float) $dados['diaria']),
        };
    }

    private function itens(): array
    {
        $fixos = [
            new QuartoSimples('Quarto Simples', 120.0),
            new QuartoDuplo('Quarto Duplo', 180.0),
            new Suite('Suíte Master', 300.0),
        ];

        // Os cadastrados ficam na sessão como arrays de dados.
        // Aqui cada array volta a ser um objeto.
        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('quartos', [])
        );

        return array_merge($fixos, $cadastrados);
    }

    public function index()
    {
        return view('quartos.index', ['quartos' => $this->itens()]);
    }

    public function show(int $indice)
    {
        $quartos = $this->itens();

        if (! isset($quartos[$indice])) {
            abort(404);
        }

        return view('quartos.show', ['quarto' => $quartos[$indice]]);
    }

    public function json()
    {
        $dados = array_map(fn (Quarto $quarto) => $quarto->paraArray(), $this->itens());

        return response()->json($dados);
    }

    public function create()
    {
        return view('quartos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:simples,duplo,suite',
            'nome' => 'required|min:3',
            'diaria' => 'required|numeric',
        ]);

        try {
            $quarto = $this->criar($dados);
        } catch (InvalidArgumentException $e) {
            // A regra da classe recusou: volta ao formulário com a mensagem.
            return back()->withErrors(['diaria' => $e->getMessage()])->withInput();
        }

        // Guarda os DADOS, não o objeto.
        session()->push('quartos', $dados);

        return redirect()->route('quartos.index')
            ->with('sucesso', "{$quarto->getNome()} cadastrado!");
    }
}
