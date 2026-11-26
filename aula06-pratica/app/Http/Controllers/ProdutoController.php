<?php

namespace App\Http\Controllers;

class ProdutoController extends Controller
{
    private function produtos(): array
    {
        return [
            1 => ['nome' => 'Queijo coalho', 'preco' => 25.90, 'descricao' => 'Queijo artesanal feito na serra.'],
            2 => ['nome' => 'Doce de leite', 'preco' => 18.50, 'descricao' => 'Doce de leite cremoso de fazenda.'],
            3 => ['nome' => 'Mel de abelha', 'preco' => 32.00, 'descricao' => 'Mel silvestre puro, 500 g.'],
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
}
