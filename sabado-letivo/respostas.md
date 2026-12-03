# Respostas: sábado letivo (28/11/2026)

Nome: Davi Maciel
Tema: 09 - Pousada

## R02: Classes do domínio

### Saída do tinker
```
240
390
660
Array
(
 [nome] => Quarto Duplo
 [tipo] => duplo
 [diaria] => 180
)
InvalidArgumentException: A diária deve ser maior que zero.
```
(O `echo` mostra `240` e não `240.0` porque o PHP não imprime a casa decimal de um float inteiro. No `print_r`, a diária aparece como `180`, pelo mesmo motivo.)

a) Saída colada acima: uma filha de cada tipo com `calcularPreco(2)` (240, 390 e 660), o `paraArray()` de um QuartoDuplo e a `InvalidArgumentException` com diária 0.
b) Tabela de classes preenchida no README.md: sim.
c) O PHP procura a classe pelo caminho do arquivo (autoload do Composer, padrão PSR-4). Como `App\` aponta para a pasta `app/`, a classe `App\Domain\Pousada\QuartoDuplo` precisa estar em `app/Domain/Pousada/QuartoDuplo.php`. Se o nome ou a pasta forem diferentes, o `new` não encontra a classe.

## R03: Rotas rápidas

### Saídas
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8001
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:24:15 GMT
Content-Type: application/json

{"sistema":"Pousada Recanto do Sert\u00e3o","tema":"Tema 09: reservas de quartos da pousada","autor":"Davi Maciel","versao":"1.0"}
```
```
HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8001
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:24:15 GMT
Content-Type: text/html; charset=utf-8

Sistema em manutenção
```
```
HTTP/1.1 302 Found
Host: 127.0.0.1:8001
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:24:15 GMT
Location: /
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/'" />

        <title>Redirecting to /</title>
    </head>
    <body>
        Redirecting to <a href="/">/</a>.
    </body>
</html>
```
(As linhas `Set-Cookie`, que são cookies de sessão muito longos, foram removidas da colagem.)

a) Content-Type do /status: `application/json`. Location do /inicio: `Location: /`.
b) `/simular/abc` respondeu `HTTP/1.1 404 Not Found`. A closure não rodou porque a rota tem `whereNumber('noites')`, que só aceita dígitos; "abc" não casa com ela. Como o projeto tem um `Route::fallback` no fim (R06), é ele que responde com a página "Página não encontrada".
c) Participaram: a rota (routes/web.php), a closure (que faz o papel do Controller) e a classe QuartoSimples (a regra de preço, que é a parte do Model, sem banco). Não teve View, porque a resposta é só texto.

## R04: Layout, menu e página inicial

a) Os três arquivos são: `resources/views/inicio.blade.php` (a página, com `@extends`), `resources/views/layouts/app.blade.php` (o layout, com `@yield` e `@include`) e `resources/views/partials/menu.blade.php` (o menu incluído pelo layout).
b) `route('inicio')` monta o endereço a partir do nome da rota. Se o endereço mudar no web.php, os links continuam certos sem mexer no HTML. Já `href="/"` fica preso ao endereço escrito.

## R05: A lista pelo controller

a) Cada filha tem o seu `calcularPreco()`: QuartoSimples faz diária × noites (240), QuartoDuplo soma R$ 30 de limpeza (390) e Suite multiplica por 1,10 (660). A view chama sempre o mesmo nome de método; o PHP escolhe o código pela classe real do objeto. Isso é polimorfismo.
b) Caminho: `GET /quartos` -> routes/web.php (nome quartos.index) -> `QuartoController@index` -> `itens()` cria os objetos de `App\Domain\Pousada` -> view quartos.index -> HTML 200. A classe do domínio entra em `itens()`, e a view chama `tipo()` e `calcularPreco(2)` sobre cada objeto.

## R06: Detalhe, abort(404) e fallback

### Saídas
```
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
```
(GET /quartos/99)

```
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
```
(GET /qualquer-coisa)

a) Em /quartos/99 quem respondeu foi o próprio Laravel. O controller chamou `abort(404)` e o Laravel mostrou a página padrão "Not Found", porque não criei `resources/views/errors/404.blade.php`. Em /qualquer-coisa quem respondeu foi o `Route::fallback`, que mostrou a nossa view nao-encontrada, com o layout.
b) Saídas coladas acima.

## R07: JSON pelo controller

### Saídas
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8001
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:24:20 GMT
Content-Type: application/json

[{"nome":"Quarto Simples","tipo":"simples","diaria":120},{"nome":"Quarto Duplo","tipo":"duplo","diaria":180},{"nome":"Su\u00edte Master","tipo":"su\u00edte","diaria":300}]
```

a) Saída colada acima: a lista com os três quartos fixos (ainda sem cadastrados).
b) Com `response()->json($this->itens())`, sem o `paraArray()`, o JSON saiu assim:
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8001
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:24:37 GMT
Content-Type: application/json

[{},{},{}]
```
Cada objeto virou `{}`, porque `json_encode` só enxerga propriedades públicas e nome e diária são `private`. O `paraArray()` devolve um array com os dados, e por isso o JSON mostra nome, tipo e diária. Depois do teste, restaurei o `paraArray()` e confirmei que a saída voltou a ter os dados.

## R08: Formulário de cadastro

a) Testes (no lugar de "Preço", o campo do formulário se chama "Diária"):
1. Enviar vazio: volta ao formulário com três mensagens em vermelho: "The tipo field is required.", "The nome field is required." e "The diaria field is required.". As mensagens estão em inglês porque o `APP_LOCALE` do projeto é `en`.
2. Diária `abc`: volta ao formulário com "The diaria field must be a number.".
3. Diária `0`: volta ao formulário com "A diária deve ser maior que zero.".
4. Cadastro certo (Suíte Teste, diária 250): volta para a lista com a faixa verde "Suíte Teste cadastrado!" e o novo quarto aparece como link no fim da lista.

b) No teste 3 quem recusou foi a classe. O `validate` deixou passar o `0`, porque ele é numérico. Dentro de `Quarto::__construct` a diária 0 lançou `InvalidArgumentException`. O `store` pegou essa exceção no `try/catch` e fez `back()->withErrors(['diaria' => ...])->withInput()`. A mensagem chega à tela porque o `@error('diaria')` do formulário lê o erro guardado na sessão depois do redirecionamento.

c)
```
HTTP/1.1 419 unknown status
```
(`unknown status` é o texto que o curl mostra para o 419, que não faz parte da lista padrão de códigos.)
O 419 aparece porque o POST foi enviado sem o `_token` do `@csrf`. O Laravel exige que todo POST de formulário traga o token que está na sessão; isso impede que outro site envie um formulário em nome do usuário (ataque CSRF). Sem o token, o Laravel recusa antes de chegar ao `store`.

d) Porque a sessão grava em JSON: em `config/session.php` está `'serialization' => 'json'`, e o projeto está com Laravel 13.45.0 (`php artisan --version`). Um objeto com atributos `private` não vira um JSON completo, então se a sessão guardasse o objeto, o nome e a diária se perderiam. Guardo o array de dados, e o `criar()` monta o objeto de novo a cada requisição.

e) Caminho do teste 4: clique em Cadastrar -> o navegador envia `POST /quartos` com os campos e o `_token` -> o Laravel valida -> `criar()` monta a Suite -> `session()->push` guarda o array -> o Laravel responde 302 para `/quartos` -> o navegador faz `GET /quartos` -> a lista aparece com a mensagem. São 2 requisições: o POST e o GET depois do redirecionamento.

## R10: Testes finais e explicações

### route:list
```

 GET|HEAD / .. inicio › routes/web.php:7
 ANY inicio .. Illuminate\Routing › RedirectController
 GET|HEAD manutencao .. routes/web.php:34
 GET|HEAD quartos .. quartos.index › QuartoController@index
 POST quartos .. quartos.store › QuartoController@store
 GET|HEAD quartos/json .. quartos.json › QuartoController@json
 GET|HEAD quartos/novo .. quartos.create › QuartoController@create
 GET|HEAD quartos/{indice} .. quartos.show › QuartoController@show
 GET|HEAD simular/{noites} .. routes/web.php:27
 GET|HEAD sobre .. routes/web.php:14
 GET|HEAD status .. routes/web.php:18
 GET|HEAD {fallbackPlaceholder} .. routes/web.php:47

 Showing [12] routes
```

### Caminho de três requisições
1. Closure: `GET /simular/2` -> rota (web.php) -> closure -> `new QuartoSimples` -> `calcularPreco(2)` -> texto "2 noites no Quarto Simples custam R$ 240,00" -> HTTP 200.
2. Controller e view: `GET /quartos` -> rota (web.php) -> `QuartoController@index` -> objetos de `App\Domain\Pousada` (em `itens()`) -> view quartos.index -> HTML 200.
3. JSON: `GET /quartos/json` -> rota (web.php) -> `QuartoController@json` -> `itens()` + `paraArray()` -> `response()->json` -> JSON 200.

### Perguntas de revisão
1. GET pede uma página ou um dado sem mudar nada no servidor (ex.: abrir `/quartos`). POST envia dados para o servidor, que pode criar algo (ex.: enviar o formulário de cadastro em `POST /quartos`).
2. Com `declare(strict_types=1)`, o PHP não converte tipos nas chamadas dos arquivos que têm essa declaração. Testei: passar `'12'` (texto) para o parâmetro `float` da QuartoSimples gerou `TypeError: ... Argument #2 ($diaria) must be of type float, string given`. Por isso o controller converte com `(float)` antes de criar o objeto.
3. Os atributos são `private` para que nada de fora mude o nome ou a diária. Quem lê é o getter. A view mostra o nome com `$quarto->getNome()`, e o `tipo()` é público, então a view também pode chamá-lo.
4. `{{ $x }}` escapa o texto (troca `<` por entidades HTML), então um `<script>` aparece como texto. `{!! $x !!}` imprime o HTML puro. O `{{ }}` é mais seguro porque um texto digitado por alguém não consegue executar código na página. Nas minhas views uso só `{{ }}`.
5. Model: `app/Domain/Pousada/Quarto.php` e as filhas (regra de negócio, sem banco). View: `resources/views/quartos/*.blade.php`. Controller: `app/Http/Controllers/QuartoController.php`. Não há Model de banco porque não usamos banco de dados.
6. Testei: criei temporariamente a rota `/teste-depois` abaixo do `Route::fallback` e ela respondeu 200 no Laravel 13.45.0. Ou seja, nesta versão a rota abaixo do fallback funcionou, o que contraria o enunciado. Mesmo assim mantive o fallback por último, que é a organização que dá para ler e não depende dessa ordem. Restaurei o arquivo e confirmei com diff.
7. 200: `/`, `/sobre`, `/status`, `/simular/2`, `/quartos`, `/quartos/0`, `/quartos/json`, `/quartos/novo`. 302: `/inicio` (redireciona para `/`). 404: `/quartos/99` (abort), `/qualquer-coisa` e `/simular/abc` (fallback). 419: `POST /quartos` sem token. 503: `/manutencao`.
