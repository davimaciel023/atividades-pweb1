<?php

namespace App\Http\Controllers;

class ProdutoController extends Controller
{
    private function produtos(): array
    {
        return [
            1 => ['nome' => 'Queijo coalho', 'preco' => 25.90, 'descricao' => 'Queijo artesanal feito na serra.', 'categoria' => 'laticinios', 'estoque' => 12],
            2 => ['nome' => 'Doce de leite', 'preco' => 18.50, 'descricao' => 'Doce de leite cremoso de fazenda.', 'categoria' => 'doces', 'estoque' => 0],
            3 => ['nome' => 'Mel de abelha', 'preco' => 32.00, 'descricao' => 'Mel silvestre puro, 500 g.', 'categoria' => 'mel', 'estoque' => 7],
            4 => ['nome' => 'Requeijão de corte', 'preco' => 14.00, 'descricao' => 'Requeijão cremoso para passar no pão.', 'categoria' => 'laticinios', 'estoque' => 5],
            5 => ['nome' => 'Rapadura', 'preco' => 9.00, 'descricao' => 'Rapadura de engenho, 500 g.', 'categoria' => 'doces', 'estoque' => 20],
        ];
    }

    public function index()
    {
        return view('produtos.index', ['produtos' => $this->produtos()]);
    }

    public function show(int $id)
    {
        $produtos = $this->produtos();

        if (! isset($produtos[$id])) {
            abort(404);
        }

        return view('produtos.show', ['id' => $id, 'produto' => $produtos[$id]]);
    }

    public function categoria(string $categoria)
    {
        $filtrados = array_filter(
            $this->produtos(),
            fn ($produto) => $produto['categoria'] === $categoria
        );

        if (empty($filtrados)) {
            abort(404);
        }

        return view('produtos.index', ['produtos' => $filtrados, 'categoria' => $categoria]);
    }

    public function showJson(int $id)
    {
        $produtos = $this->produtos();

        if (! isset($produtos[$id])) {
            return response()->json(['erro' => "Produto {$id} não encontrado"], 404);
        }

        $produto = $produtos[$id];

        return response()->json(['id' => $id] + $produto, 200);
    }
}
