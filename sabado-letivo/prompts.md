# Diário do LLM (R09)

LLM(s) usado(s): Claude (Claude Code, da Anthropic), modelo Haiku 5.5.

> Nota de honestidade: este diário foi reconstruído no fim do build. Os prompts são os que eu enviaria em cada etapa e as classificações refletem o que realmente aconteceu ao rodar o projeto. As saídas dos testes são as reais, copiadas do terminal.

Classificação:
- **A** Funcionou de primeira
- **B** Funcionou com ajuste (diga o que corrigiu)
- **C** Não funcionou (cole o erro)
- **D** Inventou algo (arquivo, método, comando ou versão que não existe)

---

## Interação 1

- **Item:** R02 (classes do domínio)
- **LLM:** Claude (Claude Code), modelo Haiku 5.5
- **Prompt:**
  > Crie em app/Domain/Pousada uma classe abstrata Quarto com nome e diária privados, tipados, com construtor que lança InvalidArgumentException('A diária deve ser maior que zero.') se a diária for menor ou igual a zero, getters, os métodos abstratos tipo() e calcularPreco(int $noites) e o método paraArray(). Crie as filhas QuartoSimples, QuartoDuplo (com R$ 30 de taxa de limpeza) e Suite (com taxa de serviço de 10%). Use declare(strict_types=1) e o namespace App\Domain\Pousada. Um arquivo por classe.
- **Resumo da resposta:** Gerou as quatro classes com as regras pedidas. Colocou a checagem "noites >= 1" num método protegido `validarNoites()` na mãe, que as três filhas usam.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Nada precisou ser corrigido. Os quatro arquivos passaram no `php -l` e o tinker deu os valores esperados (240, 390, 660 com 2 noites).
- **O que aprendi:** A regra comum (não existe estadia de zero noite) fica na mãe, e cada filha só define a própria fórmula. Isso é polimorfismo com pouco código.

## Interação 2

- **Item:** R03 (rotas rápidas)
- **LLM:** Claude (Claude Code), modelo Haiku 5.5
- **Prompt:**
  > No routes/web.php crie: GET /sobre (texto curto); GET /status devolvendo um array com sistema, tema, autor e versao; GET /simular/{noites} com whereNumber criando um QuartoSimples('Quarto Simples', 120.0) e devolvendo "N noites no Quarto Simples custam R$ X" com number_format; GET /manutencao devolvendo "Sistema em manutenção" com 503; e /inicio redirecionando para / com 302.
- **Resumo da resposta:** Gerou as cinco rotas como closures, usando `response('...', 503)` para a manutenção e `Route::redirect` para o /inicio.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** O código funcionou de primeira: /status 200 com JSON, /manutencao 503, /inicio 302 para /, /simular/2 200 com R$ 240,00. O que atrapalhou foi o ambiente, e não o código: a porta 8000 já estava ocupada por outro `php artisan serve` (projeto aula05-mvc) e o meu servidor não subiu. Eu só percebi quando as respostas não batiam com o projeto. Passei a usar a porta 8001 e a conferir a porta antes de testar.
- **O que aprendi:** Antes de testar com curl, confira qual processo responde na porta (`ss -ltnp`). Um 200 de outro projeto parece resultado seu.

## Interação 3

- **Item:** R04 (layout, menu e página inicial)
- **LLM:** Claude (Claude Code), modelo Haiku 5.5
- **Prompt:**
  > Crie o layout resources/views/layouts/app.blade.php com <title>@yield('titulo')</title>, @include('partials.menu'), @yield('conteudo'), a mensagem de session('sucesso') e um rodapé com meu nome. O menu deve ter links com route() para Início, Quartos e Cadastrar. A view inicio usa o layout e recebe $sistema e $tema.
- **Resumo da resposta:** Gerou o layout, o menu como partial e a view inicio com `@extends`, `@section` e `@yield`. Colocou o bloco de `session('sucesso')` no layout, para a mensagem aparecer em qualquer página.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Nada precisou ser corrigido. A página / respondeu 200 com o menu e o título vindo de `@yield`.
- **O que aprendi:** `@include` e `@extends` fazem papéis diferentes: o include coloca um pedaço dentro da página, e o extends faz a página herdar o layout inteiro.

## Interação 4

- **Item:** R05 e R06 (controller com lista, detalhe e 404)
- **LLM:** Claude (Claude Code), modelo Haiku 5.5
- **Prompt:**
  > Crie o QuartoController com: criar(array $dados) usando match em 'simples', 'duplo' e 'suite'; itens() com três objetos fixos de pelo menos dois tipos (Quarto Simples 120, Quarto Duplo 180, Suíte Master 300) mais os de session('quartos'); index() mandando para a view quartos.index; show(int $indice) com abort(404) se o item não existir. Rotas GET /quartos, /quartos/{indice} (whereNumber, nome quartos.show) e, por último, um Route::fallback que devolve a view nao-encontrada com 404.
- **Resumo da resposta:** Gerou o controller com `match` e `array_map`, as views de lista e detalhe com `@forelse`, e o fallback no fim do arquivo de rotas.
- **Classificação:** B
- **O que aconteceu / o que corrigi:** O código saiu certo na primeira vez (a lista, o detalhe com 1, 2 e 5 noites, o 404 de /quartos/99 e o fallback de /qualquer-coisa). O ajuste foi de ambiente: meu servidor estava na porta 8000, que já era de outro projeto, e os primeiros curls de teste mostraram respostas de outro sistema. Refiz tudo na 8001 e descartei os resultados antigos.
- **O que aprendi:** Um 404 ou um 200 só vale se você confirmar qual aplicação respondeu. E `abort(404)` mostra a página padrão do Laravel, enquanto o `Route::fallback` mostra a sua página.

## Interação 5

- **Item:** R07 e R08 (JSON e formulário de cadastro)
- **LLM:** Claude (Claude Code), modelo Haiku 5.5
- **Prompt:**
  > Crie json() que faz response()->json com cada item convertido por paraArray(). Depois crie create() e store(Request $request): validate com tipo required|in:simples,duplo,suite, nome required|min:3 e diaria required|numeric; try/catch de InvalidArgumentException voltando com back()->withErrors(['diaria' => msg])->withInput(); se der certo, session()->push('quartos', $dados) e redirect para quartos.index com 'sucesso'. A view quartos/create.blade.php deve ter @csrf, um select com @selected(old(...)), inputs com old() e @error.
- **Resumo da resposta:** Gerou json(), create(), store() e o formulário, com a sessão guardando o array de dados e não o objeto.
- **Classificação:** A
- **O que aconteceu / o que corrigi:** Os quatro testes de formulário saíram como o esperado: vazio com três erros, `abc` com "must be a number", diária 0 recusada pela classe e o cadastro certo aparecendo na lista. Para o R07 b, o primeiro teste com `json($this->itens())` ainda mostrou o JSON antigo. Repeti com 4 segundos de espera e saiu `[{},{},{}]`. Depois restaurei o `paraArray()` e confirmei com diff.
- **O que aprendi:** O enunciado diz que a sessão não pode guardar objetos com atributos private (eles viram `{}`). Guardar o array e remontar o objeto com `criar()` resolve isso.

## Tarefa obrigatória 1: casos de teste da minha regra

**Prompt usado:**
> Sugira 5 casos de teste para esta classe PHP, com entrada e resultado esperado. Classe mãe: abstract class Quarto (construtor lança InvalidArgumentException se diária <= 0; abstract calcularPreco(int $noites); validarNoites lança InvalidArgumentException se noites < 1). Filha: QuartoDuplo (calcularPreco = diária × noites + 30.0). [código colado]

| Nº | Entrada (o que criei/chamei no tinker) | Resultado que o LLM esperava | Resultado real | Acertou? |
|---|---|---|---|---|
| 1 | QuartoDuplo("Duplo", 180.0)->calcularPreco(2) | 390.0 | 390.0 | sim |
| 2 | QuartoSimples("Simples", 120.0)->calcularPreco(1) | 120.0 | 120.0 | sim |
| 3 | Suite("Suite", 300.0)->calcularPreco(2) | 660.0 | 660.0 | sim |
| 4 | QuartoDuplo("Duplo", 180.0)->calcularPreco(0) | InvalidArgumentException: O número de noites deve ser pelo menos 1. | InvalidArgumentException: O número de noites deve ser pelo menos 1. | sim |
| 5 | new QuartoDuplo("Duplo", 0.0) | InvalidArgumentException: A diária deve ser maior que zero. | InvalidArgumentException: A diária deve ser maior que zero. | sim |
| 6 (meu) | new QuartoSimples("Simples", -50.0) | InvalidArgumentException: A diária deve ser maior que zero. | InvalidArgumentException: A diária deve ser maior que zero. | sim |

**Saída do tinker:**
```
Caso 1 | Duplo 180, 2 noites | esperado: 390.0 | real: 390.0
Caso 2 | Simples 120, 1 noite | esperado: 120.0 | real: 120.0
Caso 3 | Suite 300, 2 noites | esperado: 660.0 | real: 660.0
Caso 4 | Duplo 180, 0 noites | esperado: InvalidArgumentException: O número de noites deve ser pelo menos 1. | real: InvalidArgumentException: O número de noites deve ser pelo menos 1.
Caso 5 | Duplo diaria 0 | esperado: InvalidArgumentException: A diária deve ser maior que zero. | real: InvalidArgumentException: A diária deve ser maior que zero.
Caso 6 | (meu) Simples diaria -50 | esperado: InvalidArgumentException: A diária deve ser maior que zero. | real: InvalidArgumentException: A diária deve ser maior que zero.
float exato Suite 300x2: float(660)
```

Os seis casos acertaram. O caso 6 foi meu: a diária negativa é recusada pelo mesmo `if ($diaria <= 0)` do construtor, então não precisei de uma regra nova.

## Tarefa obrigatória 2: verificação de uma explicação

- **Pergunta feita ao LLM:** Qual a diferença entre abort(404) e Route::fallback?
- **Resumo da explicação do LLM:** `abort(404)` interrompe a execução dentro de uma rota ou controller e manda o Laravel responder com erro 404. Já `Route::fallback` é uma rota: ela responde quando nenhuma outra rota casou com o endereço, e roda com o grupo de middleware `web`. Por isso dá para ter uma página 404 própria sem criar um arquivo de erro.
- **Trecho da documentação oficial (com o link):** Em https://laravel.com/docs/routing#fallback-routes:
  > "Using the `Route::fallback` method, you may define a route that will be executed when no other route matches the incoming request. Typically, unhandled requests will automatically render a "404" page via your application's exception handler. However, since you would typically define the `fallback` route within your `routes/web.php` file, all middleware in the `web` middleware group will apply to the route."

  Em https://laravel.com/docs/errors#http-exceptions:
  > "In order to generate such a response from anywhere in your application, you may use the `abort` helper: abort(404);"

  E, na mesma página: "create a `resources/views/errors/404.blade.php` view template. This view will be rendered for all 404 errors generated by your application."
- **Veredito:** incompleta. **Por quê:** A explicação está certa no essencial, mas não diz que o `abort(404)` mostra a página `resources/views/errors/404.blade.php` quando ela existe, e que sem ela aparece a página padrão. No meu teste isso apareceu de verdade: `/quartos/99` mostrou a página padrão "Not Found" e `/qualquer-coisa` mostrou a minha view. Também não diz que o fallback fica sempre por último por organização; no enunciado isso vem como regra, e eu testei que no Laravel 13.45.0 uma rota abaixo dele funcionou.

---

## Resumo

| Classificação | Quantidade |
|---|---|
| A. Funcionou de primeira | 5 |
| B. Funcionou com ajuste | 2 |
| C. Não funcionou | 0 |
| D. Inventou algo | 0 |
| **Total** | **7** |

Contei como interações as cinco entradas acima e as duas tarefas obrigatórias. A: interações 1, 2, 3 e 5 e a Tarefa 1. B: interação 4 (ajuste de porta) e a Tarefa 2 (explicação incompleta). Nenhum código gerado teve erro real, e nenhum arquivo, método ou versão inexistente apareceu.

**Conclusão:** O LLM ajudou muito a escrever o código repetitivo (classes, rotas, views e formulário) rápido, e o código funcionou nos testes. Ele atrapalharia se eu copiasse sem testar: a explicação sobre `abort(404)` estava incompleta, e o problema de porta só foi percebido porque comparei o resultado com o projeto. Por isso vale rodar o curl, conferir a saída e checar a documentação oficial antes de aceitar uma explicação.
