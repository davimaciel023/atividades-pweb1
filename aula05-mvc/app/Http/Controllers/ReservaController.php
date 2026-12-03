<?php

namespace App\Http\Controllers;

use App\Domain\CatalogoQuartos;
use App\Domain\Hospede;
use App\Domain\Quarto;
use App\Domain\Reserva;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    /** Reservas ficam na sessão; o índice na lista serve de identificador na URL. */
    public function index(): View
    {
        return view('reservas.index', ['reservas' => $this->reservas()]);
    }

    public function create(): View
    {
        return view('reservas.create', [
            'quartos' => CatalogoQuartos::todos(session('cadastrados', [])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'hospede_nome' => 'required|string|max:120',
            'hospede_cpf' => 'required|string|max:20',
            'hospede_idade' => 'required|integer|min:0|max:120',
            'quarto_numero' => 'required|integer|min:1',
            'data_entrada' => 'required|date_format:Y-m-d',
            'diarias' => 'required|integer|min:1|max:30',
        ]);

        $quarto = CatalogoQuartos::porNumero(
            CatalogoQuartos::todos(session('cadastrados', [])),
            (int) $dados['quarto_numero']
        );
        if ($quarto === null) {
            return back()->withInput()->withErrors(['quarto_numero' => 'Quarto não encontrado.']);
        }

        $reservas = $this->reservas();
        $codigo = 1 + max(array_map(fn (Reserva $r) => $r->getCodigo(), $reservas) ?: [0]);

        try {
            $reserva = new Reserva($codigo, $quarto, $dados['data_entrada'], (int) $dados['diarias']);
            $reserva->adicionarHospede(new Hospede(
                $dados['hospede_nome'],
                $dados['hospede_cpf'],
                (int) $dados['hospede_idade']
            ));
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['reserva' => $e->getMessage()]);
        }

        foreach ($reservas as $existente) {
            if ($existente->conflitaCom($reserva)) {
                return back()->withInput()->withErrors([
                    'reserva' => "O quarto {$quarto->getNumero()} já está reservado nesse período.",
                ]);
            }
        }

        // Guarda dados simples (a sessão grava JSON); o objeto é refeito em reservas().
        session()->push('reservas', [
            'codigo' => $codigo,
            'quarto_numero' => $quarto->getNumero(),
            'data_entrada' => $dados['data_entrada'],
            'diarias' => (int) $dados['diarias'],
            'hospedes' => [[
                'nome' => $dados['hospede_nome'],
                'cpf' => $dados['hospede_cpf'],
                'idade' => (int) $dados['hospede_idade'],
            ]],
        ]);

        return redirect()->route('reservas.index')->with('sucesso', 'Reserva cadastrada!');
    }

    public function show(string $reserva): View
    {
        return view('reservas.show', ['reserva' => $this->encontrar($reserva)]);
    }

    /** Edição não faz parte do escopo desta aula. */
    public function edit(string $reserva): never
    {
        abort(404);
    }

    public function update(Request $request, string $reserva): never
    {
        abort(404);
    }

    public function destroy(string $reserva): RedirectResponse
    {
        $this->encontrar($reserva);

        $lista = session('reservas', []);
        unset($lista[(int) $reserva]);
        session(['reservas' => array_values($lista)]);

        return redirect()->route('reservas.index')->with('sucesso', 'Reserva excluída!');
    }

    /** @return Reserva[] */
    private function reservas(): array
    {
        $quartos = CatalogoQuartos::todos(session('cadastrados', []));

        $lista = [];
        foreach (session('reservas', []) as $indice => $dados) {
            $lista[$indice] = $this->reconstruir($dados, $quartos);
        }
        return $lista;
    }

    /** @param Quarto[] $quartos */
    private function reconstruir(array $dados, array $quartos): Reserva
    {
        $reserva = new Reserva(
            (int) $dados['codigo'],
            CatalogoQuartos::porNumero($quartos, (int) $dados['quarto_numero']),
            $dados['data_entrada'],
            (int) $dados['diarias']
        );
        foreach ($dados['hospedes'] as $h) {
            $reserva->adicionarHospede(new Hospede($h['nome'], $h['cpf'], (int) $h['idade']));
        }
        return $reserva;
    }

    private function encontrar(string $indice): Reserva
    {
        $lista = $this->reservas();
        if (!ctype_digit($indice) || !isset($lista[(int) $indice])) {
            abort(404);
        }
        return $lista[(int) $indice];
    }
}
