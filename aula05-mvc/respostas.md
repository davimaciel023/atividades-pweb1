# Aula 05: Rotas, Views e Controllers no Laravel
Nome: Davi Maciel e Silva
Tema: Pousada Serra Verde (tema 09 do trabalho de OO)

> Uso Linux, então troquei o `curl.exe` do PowerShell por `curl`.

No tema, o que a aula chama de "produtos" virou **quartos**. A composição da aula é a classe `Reserva`, que tem um `Quarto` e um ou mais `Hospede`s.

Nas saídas, tirei as linhas de progresso do curl e os cabeçalhos `Set-Cookie`. Em páginas HTML grandes, mostrei só o trecho importante (dentro do `<main>`), e marquei os cortes com `...`. Linhas muito longas (CSS e SVG dentro do HTML) também foram cortadas com `...`.

## Atividade 01: Primeiras rotas

### O que fiz
- Em `routes/web.php` criei as rotas `/sobre`, que devolve o texto `Sistema da Pousada Serra Verde`, e `/contato`, que devolve `view('contato')`, com a view `resources/views/contato.blade.php` em HTML simples.
- Nessa atividade a rota `/` ainda era a rota padrão do Laravel (a welcome). Os nomes das rotas vieram depois: `sobre` na atividade 03, e `inicio` e `contato` na atividade 05.
- Rodei `php artisan route:list` para conferir as rotas cadastradas.

### Saídas

**curl -i http://127.0.0.1:8000/sobre**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:25 GMT

Sistema da Pousada Serra Verde
```

**curl -i http://127.0.0.1:8000/contato**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:25 GMT

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contato</title>
</head>
<body>
    <p>Fale com a Pousada Serra Verde pelo telefone (88) 3000-0000 ou pelo e-mail contato@pousadaserraverde.com.br.</p>
</body>
</html>
```

**php artisan route:list**

```text
 GET|HEAD / .. routes/web.php:5
 GET|HEAD contato .. routes/web.php:13
 GET|HEAD sobre .. routes/web.php:9
 GET|HEAD storage/{path} storage.local › vendor/laravel/framework/src/Illum…
 PUT storage/{path} storage.local.upload › vendor/laravel/framework/sr…
 GET|HEAD up .. Illuminate\Foundation › HealthCheck

 Showing [6] routes
```

![Contato](prints/a01-contato.png)

### Perguntas

**1. Qual é o Content-Type de /sobre e /contato? Por que os dois são iguais?**
Os dois vêm com `Content-Type: text/html; charset=utf-8`. Eu não defini esse cabeçalho em lugar nenhum. Quando a rota devolve uma string, o Laravel embrulha essa string numa resposta e usa `text/html; charset=UTF-8` por padrão. A view do `/contato` também sai como `text/html`, então o cabeçalho é igual nas duas, mesmo que o conteúdo seja diferente.

**2. O que significa cada coluna do route:list?**
- **Method**: os verbos HTTP que a rota aceita (`GET|HEAD`, `POST`, `PUT|PATCH`, `DELETE`). O `HEAD` aparece junto do `GET` porque o Laravel responde `HEAD` para as rotas `GET`.
- **URI**: o caminho que a rota atende, sem o domínio.
- **Name**: o nome da rota (`inicio`, `sobre`, `contato`), usado no `route()` para gerar links.
- **Action**: o que roda quando a rota é chamada. Para closures aparece o arquivo e a linha (`routes/web.php:9`). Para controllers aparece `Controller@método`, como vou mostrar na atividade 07.

## Atividade 02: Parâmetros na URL

### O que fiz
- Criei a rota `/quartos/{id}` com `->whereNumber('id')`, para aceitar só números no `id`.
- Criei a rota `/saudacao/{nome?}`, com o parâmetro opcional. Na versão final a função tem `string $nome = 'visitante'`.
- Testei com e sem o nome, e depois tirei o `= 'visitante'` de propósito para ver o erro.

### Saídas

**curl -i http://127.0.0.1:8000/quartos/7**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:28 GMT

Detalhes do quarto número 7
```

**curl -s -i http://127.0.0.1:8000/quartos/abc | head -20**

```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 19:04:28 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Not Found</title>

        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe  ...
        </style>
```

**curl -s http://127.0.0.1:8000/quartos/abc | grep -i '<title>'**

```text
        <title>Not Found</title>
```

Com o valor padrão `= 'visitante'` na função:

**curl -i http://127.0.0.1:8000/saudacao**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:28 GMT

Olá, visitante!
```

**curl -i http://127.0.0.1:8000/saudacao/Ana**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:28 GMT

Olá, Ana!
```

Depois tirei o `= 'visitante'` da função e fiz a requisição sem nome:

**curl -s -i http://127.0.0.1:8000/saudacao | head -20**

```text
HTTP/1.1 500 Internal Server Error
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 19:04:32 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">

    <title>Laravel</title>

    <link
        rel="icon" type="image/svg+xml"
```

O log do Laravel registrou o erro (a linha foi cortada no meio; a mensagem completa diz `0 passed ... and exactly 1 expected`):

**sed -n '812,816p' storage/logs/laravel.log (ultima entrada do log)**

```text
[2026-12-02 19:04:31] local.ERROR: Too few arguments to function Illuminate\Routing\RouteFileRegistrar::{closure:/tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/routes/web.php:21}(), 0 passed in /tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/vendor/laravel/framework/src/Illuminate/Routing/CallableDispatc ...
[stacktrace]
#0 /tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/vendor/laravel/framework/src/Illuminate/Routing/CallableDispatcher.php(39): Illuminate\\Routing\\RouteFileRegistrar->{closure:/tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/routes/web.php:21}()
#1 /tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/vendor/laravel/framework/src/Illuminate/Routing/Route.php(254): Illuminate\\Routing\\CallableDispatcher->dispatch()
#2 /tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/vendor/laravel/framework/src/Illuminate/Routing/Route.php(219): Illuminate\\Routing\\Route->runCallable()
```

### Perguntas

**1. Por que /quartos/abc dá 404?**
Porque a rota tem `->whereNumber('id')`. O `abc` não é número, então nenhuma rota combina com a URL. Sem rota para o caminho, o Laravel responde 404. Nessa hora ainda não existia o fallback da atividade 03, por isso a página era a 404 padrão do Laravel (o título `Not Found` aparece na saída).

**2. O que o `?` faz em `{nome?}`?**
Ele torna o parâmetro opcional. Assim a URL `/saudacao` (sem nome) também é aceita. Sem o `?`, a rota só existe quando o segmento vem preenchido.

**3. O que aconteceu sem o `= 'visitante'`?**
O Laravel respondeu `500 Internal Server Error`. O `?` deixou a URL sem nome, mas a função ainda exige um argumento. Como nenhum valor chegou e a função não tinha um valor padrão, o PHP lançou um `ArgumentCountError`: "Too few arguments ... 0 passed ... and exactly 1 expected". Com o `= 'visitante'`, o PHP usa o valor padrão quando nada chega.

## Atividade 03: Redirecionamento e nomes de rota

### O que fiz
- Criei `Route::redirect('/inicio', '/')`, que manda `/inicio` para `/`.
- Troquei a URI de `/sobre` para `/quem-somos`, mantendo o mesmo nome `sobre`.
- Criei um `Route::fallback`, que responde 404 com a mensagem "Essa página não existe no sistema da Pousada." para qualquer endereço que não case com nenhuma rota.

### Saídas

**curl -i http://127.0.0.1:8000/inicio**

```text
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:38 GMT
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

**curl -i http://127.0.0.1:8000/qualquer-coisa**

```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:38 GMT
Content-Type: text/html; charset=utf-8

Essa página não existe no sistema da Pousada.
```

**curl -s http://127.0.0.1:8000/contato | grep -i href**

```text
    <p><a href="http://127.0.0.1:8000/quem-somos">Sobre o sistema</a></p>
```

**curl -i http://127.0.0.1:8000/quem-somos**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:41 GMT

Sistema da Pousada Serra Verde
```

Com a URI antiga, `/sobre` agora cai no fallback:

**curl -i http://127.0.0.1:8000/sobre**

```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:41 GMT
Content-Type: text/html; charset=utf-8

Essa página não existe no sistema da Pousada.
```

### Perguntas

**1. Qual o status de /inicio e o que diz o cabeçalho Location?**
O status é `302 Found`, que é um redirecionamento. O cabeçalho `Location: /` diz ao navegador para onde ele deve ir, e o corpo da resposta traz um `meta refresh` como alternativa. Esse é o caso de redirecionamento dos códigos de status e cabeçalhos HTTP que vimos na Aula 01: a resposta não tem a página, só o endereço novo.

**2. Por que o link de Contato continuou funcionando depois que mudei a URL?**
Porque o link não foi escrito à mão. Na view de contato ele é gerado com `route('sobre')`, e o `route()` monta a URL a partir do **nome** da rota, não da URI. Quando troquei a URI para `/quem-somos`, o link gerado passou a apontar para o novo endereço, sem eu precisar mexer no `href`. A saída do `grep` acima mostra isso.

## Atividade 04: Métodos HTTP e CSRF

### O que fiz
- Criei `Route::post('/mensagem', ...)`, que devolve "Mensagem recebida".
- Para ver o 405, comentei temporariamente o `Route::fallback`. Depois devolvi o fallback ao arquivo, por isso hoje o `GET /mensagem` responde 404.

### Saídas

Com o fallback ativo, o GET em `/mensagem` (que só existe para POST):

**curl -i http://127.0.0.1:8000/mensagem**

```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:48 GMT
Content-Type: text/html; charset=utf-8

Essa página não existe no sistema da Pousada.
```

O POST sem token CSRF:

**curl -i -X POST http://127.0.0.1:8000/mensagem | head -20**

```text
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 19:04:48 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Page Expired</title>

        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe  ...
o{transform:rotate(1turn)}}@keyframes spin{0%{transform:rotate(0deg)}to{transform:rotate(1turn)}}@-webkit-keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@keyframes ping{0%{transform:scale(1);opacity:1}75%,to{transform:scale(2);opacity:0}}@-webkit-keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@keyframes pulse{0%,to{opacity:1}50%{opacity:.5}}@-webkit-keyframes  ...
        </style>
```

**curl -s -X POST http://127.0.0.1:8000/mensagem | grep -i '<title>'**

```text
        <title>Page Expired</title>
```

Com o fallback comentado, o GET em `/mensagem` passa a responder 405:

**curl -s -i http://127.0.0.1:8000/mensagem | head -20**

```text
HTTP/1.1 405 Method Not Allowed
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
allow: POST
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 19:04:51 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">

    <title>Laravel</title>

    <link
        rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg viewBox='0 -.11376601 49.74245785 51.31690859' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='m49.626 11.564a.809.809 0 0 1 .028.209v10.972a.8.8 0 0 1 -.402.694l-9.209 5.302v10.509c0 .286-.152.55-.4.694l-19.223 11.066c-.044.025-.092.041-.14.058-.018.006-.035.017-.054.022a.805.805 0 0 1 -.41 0c-.022-.006-.042-.018-.063-.026-.044-.016-.09-.03-.132-.054l-19.21 ...
```

**curl -s http://127.0.0.1:8000/mensagem | grep -i 'not supported'**

```text
            The GET method is not supported for route mensagem. Supported methods: POST.
```

Status de cada caso:

**curl -s -o /dev/null -w '%{http_code}' http://127.0.0.1:8000/sobre**

```text
200
```

**curl -s -o /dev/null -w '%{http_code}' http://127.0.0.1:8000/inicio**

```text
302
```

**curl -s -o /dev/null -w '%{http_code}' http://127.0.0.1:8000/quartos/abc**

```text
404
```

| Requisição | Status | O que significa |
|---|---|---|
| GET /sobre | 200 OK | existe uma rota GET para `/sobre`, então a página é devolvida |
| GET /inicio | 302 Found | a rota de redirecionamento manda o navegador para `/` |
| GET /quartos/abc | 404 Not Found | o `id` precisa ser número (`whereNumber`), então nenhuma rota combina |
| GET /mensagem | 404 (com fallback) / 405 (sem fallback) | a rota só aceita POST; com o fallback ativo, ele responde antes do Laravel checar o verbo |
| POST /mensagem | 419 Page Expired | o POST chegou sem um token CSRF válido, então foi recusado antes da rota |

### Perguntas

**1. Por que GET /mensagem deu 404 e não 405?**
Porque o `Route::fallback` é uma rota "pega-tudo" para requisições que não casam com nenhuma rota. Com ele ativo, o GET em `/mensagem` cai no fallback, que responde 404 antes de o Laravel perceber que o caminho existe com outro verbo. Quando comentei o fallback, o Laravel passou a responder `405 Method Not Allowed`, com o cabeçalho `allow: POST` e a mensagem "The GET method is not supported for route mensagem. Supported methods: POST.".

**2. Por que o POST pelo curl deu 419?**
O 419 (Page Expired) é a proteção CSRF (Cross-Site Request Forgery) do Laravel. Requisições que mudam dados, como POST, PUT, PATCH e DELETE, precisam de um token. O meu curl não mandou o token, então o Laravel recusou a requisição antes de rodar a rota.

**3. Qual a relação com o cookie XSRF-TOKEN que vimos na aula anterior (atividade 02)?**
Na aula anterior vi os cookies `XSRF-TOKEN` e `laravel-session`. Eles vêm no cabeçalho `Set-Cookie` das respostas (que tirei das saídas para deixar mais limpo). O `laravel-session` guarda a sessão no servidor, e o token CSRF fica ligado a essa sessão. O `XSRF-TOKEN` é uma cópia desse token que o Laravel entrega ao navegador. Um JavaScript (fetch ou axios, por exemplo) pode devolver esse valor no cabeçalho `X-XSRF-TOKEN`. Um formulário HTML não precisa do cookie, ele usa o campo `_token`.

**4. Como o meu formulário passa pela proteção?**
Com a diretiva `@csrf` dentro do `<form>`. Ela gera um `<input type="hidden" name="_token" value="...">`, com o token da sessão. Quando o formulário é enviado, o Laravel compara esse valor com o da sessão e deixa a requisição passar. Na atividade 09 aparece esse campo no HTML da página de cadastro.

## Atividade 05: Views com Blade

### O que fiz
- Criei o layout `resources/views/layouts/app.blade.php`, com `@yield('titulo')` e `@yield('conteudo')`, e o menu em `partials/menu.blade.php`, incluído com `@include`.
- Criei as views `inicio`, `sobre` e `contato`, que usam `@extends('layouts.app')` e `@section`.
- Movi o CSS para `public/css/estilo.css` e ligo nele com `asset()`.
- Testei tirando o `@endsection` de `sobre.blade.php`, para ver o erro.

### Saídas

Página de contato, já com o layout:

**curl -i http://127.0.0.1:8000/contato | head -80**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:04:58 GMT

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato | Pousada Serra Verde</title>
    <link rel="stylesheet" href="http://127.0.0.1:8000/css/estilo.css">
</head>
<body>
    <header class="topo">
    <h1 class="marca">Pousada Serra Verde</h1>
    <nav>
        <a href="http://127.0.0.1:8000">Início</a>
        <a href="http://127.0.0.1:8000/sobre">Sobre</a>
        <a href="http://127.0.0.1:8000/contato">Contato</a>
    </nav>
</header>

    <main>
        
            <h2>Contato</h2>
    <p>Fale com a Pousada Serra Verde pelo telefone (88) 3000-0000 ou pelo e-mail contato@pousadaserraverde.com.br.</p>
    <p><a href="http://127.0.0.1:8000/sobre">Conheça a pousada</a></p>
    </main>

    <footer>
        <p>Programação Web I | IFCE Campus Boa Viagem</p>
    </footer>
</body>
</html>
```

Contagem de diretivas no HTML recebido:

**curl -s http://127.0.0.1:8000/contato | grep -c '@extends\|@yield'**

```text
0
```

As views compiladas pelo Blade:

**ls storage/framework/views | head**

```text
7b44641de48c503bda3ee118dff363bf.php
a4d5ee9135e90b468d8aca8cb0622e96.php
b396e93040e478898867d5ba164c78d1.php
```

Com o `@endsection` removido de `sobre.blade.php`:

**curl -s -i http://127.0.0.1:8000/sobre | head -20**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 19:05:01 GMT


<h2>Sobre a pousada</h2>
    <p>Sistema da Pousada Serra Verde</p>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre | Pousada Serra Verde</title>
```

![Início](prints/a05-inicio.png)

![Sobre](prints/a05-sobre.png)

![Contato](prints/a05-contato.png)

![Código-fonte da página /contato (Ctrl+U), sem `@extends` nem `@yield`](prints/a05-codigo-fonte.png)

### Perguntas

**1. Por que não aparece `@extends` nem `@yield` no HTML que chega no navegador?**
Porque o Blade é compilado no servidor. O Laravel transforma cada arquivo `.blade.php` em PHP puro, guardado em `storage/framework/views` (a listagem acima mostra esses arquivos), e executa esse PHP. O navegador recebe só o HTML final. O `grep` deu 0 linhas, então não sobrou nenhuma diretiva no HTML.

**2. Por que o CSS fica em `public/` e não em `resources/`?**
Porque só a pasta `public/` é a raiz web: é a única parte que o servidor entrega diretamente pelo navegador, e o `public/index.php` é o ponto de entrada da aplicação. Um arquivo em `resources/` não tem URL. Por isso o layout usa `asset('css/estilo.css')`, que gera `http://127.0.0.1:8000/css/estilo.css`.

**3. O que aconteceu quando tirei o @endsection?**
Eu esperava um erro do Blade, mas o Laravel 13 não reclamou. A página `/sobre` respondeu `200 OK`, e o conteúdo da seção (`<h2>Sobre a pousada</h2>`) saiu antes do `<!DOCTYPE html>` do layout, ou seja, fora do `<main>`. Quando coloquei o `@endsection` de volta, a página voltou a ficar certa. Ou seja: a falta da diretiva não gerou um aviso, mas quebrou a estrutura do HTML.

## Atividade 06: Exibindo dados na view

### O que fiz
- Criei o `QuartoController` com o método `index()`, que manda uma lista de quartos para `quartos/index.blade.php`. Nessa etapa a lista era fixa no controller, com os quartos Simples 101, Duplo 102 e Suíte 201.
- Na view usei `@forelse` para percorrer a lista, com `@empty` para a lista vazia.
- Testei o escape de HTML: primeiro com `{{ }}`, depois com `{!! !!}` de propósito, para ver a diferença, e voltei para `{{ }}`.
- Adaptei o limite do destaque (`Destaque`) para diárias acima de R$ 200,00, e não de R$ 30,00 como no enunciado, porque as diárias da pousada são bem maiores que R$ 30.

### Saídas

Lista com os quartos:

**curl -s http://127.0.0.1:8000/quartos | sed -n '/<main>/,/<\/main>/p'**

```text
    <main>
        
            <h2>Quartos da pousada</h2>
    <table>
        <thead>
            <tr>
                <th>Quarto</th>
                <th>Diária</th>
            </tr>
        </thead>
        <tbody>
                            <tr>
                    <td>Quarto Simples 101</td>
                    <td>
                        R$ 150,00
                                            </td>
                </tr>
                            <tr>
                    <td>Quarto Duplo 102</td>
                    <td>
                        R$ 220,00
                                                    <span class="destaque-preco">Destaque</span>
                                            </td>
                </tr>
                            <tr>
                    <td>Suíte 201</td>
                    <td>
                        R$ 380,00
                                                    <span class="destaque-preco">Destaque</span>
                                            </td>
                </tr>
                    </tbody>
    </table>
    </main>
```

![Quartos](prints/a06-quartos.png)

Lista vazia:

**curl -s http://127.0.0.1:8000/quartos | sed -n '/<main>/,/<\/main>/p'**

```text
    <main>
        
            <h2>Quartos da pousada</h2>
    <table>
        <thead>
            <tr>
                <th>Quarto</th>
                <th>Diária</th>
            </tr>
        </thead>
        <tbody>
                            <tr>
                    <td colspan="2">Nenhum quarto cadastrado.</td>
                </tr>
                    </tbody>
    </table>
    </main>
```

![Página /quartos com a lista vazia](prints/a06-lista-vazia.png)

Texto com `<script>` exibido com `{{ }}` (escapado):

**curl -s http://127.0.0.1:8000/quartos | grep -n -i 'script'**

```text
52:                    <td>&lt;script&gt;alert(&#039;invadido&#039;)&lt;/script&gt;</td>
```

Mesmo texto exibido com `{!! !!}` (sem escape):

**curl -s http://127.0.0.1:8000/quartos | grep -n -i 'script'**

```text
52:                    <td><script>alert('invadido')</script></td>
```

![Texto de `<script>` escapado com `{{ }}` em /quartos](prints/a06-xss-escapado.png)

![Script executado com `{!! !!}` em /quartos](prints/a06-xss-executado.png)

O `alert()` rodou no navegador; no print ele aparece como uma caixa porque o navegador headless não captura janelas de alerta.

### Perguntas

**1. Qual a diferença entre `{{ }}` e `{!! !!}`?**
`{{ }}` escapa o conteúdo: o Laravel passa o valor pela função `htmlspecialchars`, como vimos na Aula 02. Por isso `<script>` vira `&lt;script&gt;` e aparece como texto na tela. `{!! !!}` imprime o valor cru, sem escapar. Com ele, o navegador recebe a tag `<script>` de verdade e executaria o código. Por isso uso `{!! !!}` só com conteúdo confiável, e para dados que vêm de usuários eu deixo sempre `{{ }}`.

**2. Qual a vantagem do `@forelse` em relação a `@foreach` com `@if`?**
Com `@forelse`, o bloco `@empty` cuida da lista vazia no mesmo lugar em que a lista é percorrida. Com `@foreach` eu precisaria de um `@if` por fora para checar se a lista tem itens, e o código fica mais longo. Na view de quartos, o `@empty` mostra a linha "Nenhum quarto cadastrado." sem precisar de mais nenhuma condição.

## Atividade 07: Controllers

### O que fiz
- Criei o `PaginaController` com `php artisan make:controller PaginaController`.
- Coloquei os métodos `inicio()`, `sobre()` e `contato()` no controller, cada um devolvendo `view(...)`.
- Troquei as rotas de `/`, `/sobre` e `/contato` para `[PaginaController::class, 'metodo']`.

### Saídas

**php artisan make:controller PaginaController**

```text
 INFO Controller [app/Http/Controllers/PaginaController.php] created successfully. 
```

**php artisan route:list**

```text
 GET|HEAD / .. inicio › PaginaController@inicio
 GET|HEAD contato .. contato › PaginaController@contato
 GET|HEAD sobre .. sobre › PaginaController@sobre
 GET|HEAD storage/{path} storage.local › vendor/laravel/framework/src/Illum…
 PUT storage/{path} storage.local.upload › vendor/laravel/framework/sr…
 GET|HEAD up .. Illuminate\Foundation › HealthCheck

 Showing [6] routes
```

**grep -n namespace app/Http/Controllers/PaginaController.php**

```text
3:namespace App\Http\Controllers;
```

**grep -n -A6 '"autoload": {' composer.json**

```text
22:    "autoload": {
23-        "psr-4": {
24-            "App\\": "app/",
25-            "Database\\Factories\\": "database/factories/",
26-            "Database\\Seeders\\": "database/seeders/"
27-        }
28-    },
```

Para ver o erro de método inexistente, troquei o nome do método de `sobre` para `sobr` e fiz a requisição:

**curl -s -i http://127.0.0.1:8000/sobre | head -20**

```text
HTTP/1.1 500 Internal Server Error
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 19:05:33 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">

    <title>Laravel</title>

    <link
        rel="icon" type="image/svg+xml"
```

O log do Laravel:

**sed -n '865,869p' storage/logs/laravel.log (ultima entrada do log)**

```text
[2026-12-02 19:05:33] local.ERROR: Call to undefined method App\Http\Controllers\PaginaController::sobr() {"exception":"[object] (Error(code: 0): Call to undefined method App\\Http\\Controllers\\PaginaController::sobr() at /tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/vendor/laravel/framework/src/Illuminate/Routing/ControllerDispatcher.php:46)
[stacktrace]
#0 /tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/vendor/laravel/framework/src/Illuminate/Routing/Route.php(276): Illuminate\\Routing\\ControllerDispatcher->dispatch()
#1 /tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/vendor/laravel/framework/src/Illuminate/Routing/Route.php(216): Illuminate\\Routing\\Route->runController()
#2 /tmp/claude-1000/-home-davimaciel/b8cf8b6c-4b40-4073-aa68-bf94a5a3a494/scratchpad/copia-aula05/vendor/laravel/framework/src/Illuminate/Routing/Router.php(835): Illuminate\\Routing\\Route->run()
```

### Perguntas

**1. O que mudou na coluna Action do route:list?**
Antes apareciam closures com `routes/web.php:linha`. Agora aparecem `PaginaController@inicio`, `PaginaController@sobre` e `PaginaController@contato`. Isso mostra que a rota aponta para um método de uma classe, e não para uma função solta no arquivo de rotas.

**2. Por que o namespace `App\Http\Controllers` bate com a pasta `app/Http/Controllers`?**
Por causa do autoload PSR-4 declarado no `composer.json`: `"App\\": "app/"`. Isso diz que o namespace `App\` começa na pasta `app/`. Assim, a classe `App\Http\Controllers\PaginaController` está no arquivo `app/Http/Controllers/PaginaController.php`. O `namespace` no topo do arquivo precisa seguir o caminho da pasta.

**3. O que aconteceu com o método `sobr`?**
A rota `/sobre` continuou existindo, então o Laravel tentou chamar `PaginaController::sobr()`, que não existe. O resultado foi `500 Internal Server Error`, com o erro "Call to undefined method App\Http\Controllers\PaginaController::sobr()". Não foi 404 porque a rota casou. O erro só apareceu depois, quando o Laravel tentou executar o método.

## Atividade 08: Detalhes do quarto e a pasta Domain

### O que fiz
- Criei a pasta `app/Domain`, com o namespace `App\Domain`. Ela tem a classe abstrata `Quarto`, as filhas `QuartoSimples`, `QuartoDuplo` e `Suite`, além de `Hospede`, `Reserva`, `Pousada`, `RepositorioReservas` e o `CatalogoQuartos`, que monta os 4 quartos base. (`Pousada` e `RepositorioReservas` ainda não são usadas pelas telas.)
- Criei o método `show()` no `QuartoController`. Se o quarto não existe, ele chama `abort(404)`.
- Criei as views `quartos/index.blade.php` e `quartos/show.blade.php`, e a lista de quartos agora vem do `CatalogoQuartos`.

### Saídas

Lista com os 4 quartos base:

**curl -i http://127.0.0.1:8000/quartos**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 18:59:40 GMT

...
    <main>
        
            <h2>Quartos da pousada</h2>
    <p><a href="http://127.0.0.1:8000/quartos/create">Cadastrar novo quarto</a></p>
    <table>
        <thead>
            <tr>
                <th>Quarto</th>
                <th>Descrição</th>
                <th>Diária</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
                            <tr>
                    <td>1 (Simples)</td>
                    <td>Quarto simples 1: uma cama de solteiro, ideal para quem viaja sozinho</td>
                    <td>
                        R$ 150,00
                                            </td>
                    <td><a href="http://127.0.0.1:8000/quartos/1">Detalhes</a></td>
                </tr>
                            <tr>
                    <td>2 (Duplo)</td>
                    <td>Quarto duplo 2: cama de casal, com vista para a serra</td>
                    <td>
                        R$ 250,00
                                                    <span class="destaque-preco">Destaque</span>
                                            </td>
                    <td><a href="http://127.0.0.1:8000/quartos/2">Detalhes</a></td>
                </tr>
                            <tr>
                    <td>3 (Suíte)</td>
                    <td>Suíte 3: cama de casal e de solteiro, com hidromassagem, taxa de serviço de 10%</td>
                    <td>
                        R$ 506,00
                                                    <span class="destaque-preco">Destaque</span>
                                            </td>
                    <td><a href="http://127.0.0.1:8000/quartos/3">Detalhes</a></td>
                </tr>
                            <tr>
                    <td>4 (Duplo)</td>
                    <td>Quarto duplo 4: cama de casal, sem vista</td>
                    <td>
                        R$ 180,00
                                            </td>
                    <td><a href="http://127.0.0.1:8000/quartos/4">Detalhes</a></td>
                </tr>
                    </tbody>
    </table>
    </main>
...
```

Detalhe de um quarto existente:

**curl -i http://127.0.0.1:8000/quartos/1**

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 18:59:40 GMT

...
    <main>
        
            <h2>Quarto 1</h2>
    <ul>
        <li>Tipo: Simples</li>
        <li>Capacidade: 1 pessoa(s)</li>
        <li>Diária: R$ 150,00
                    </li>
        <li>Quarto simples 1: uma cama de solteiro, ideal para quem viaja sozinho</li>
    </ul>
    <p><a href="http://127.0.0.1:8000/quartos">Voltar para a lista</a></p>
    </main>
...
```

Quarto que não existe:

**curl -i http://127.0.0.1:8000/quartos/99**

```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 18:59:40 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Not Found</title>

        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */html{line-height:1.15;-webkit-text-size-adjust:100%}body{margin:0}a{background-color:transparent}code{font-family:monospace,monospace;font-size:1em}[hidden]{display:none}html{font-family:system-ui,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe  ...
        </style>

        <style>
            body {
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            }
        </style>
    </head>
    <body class="antialiased bg-white text-black">
        <div class="relative flex items-top justify-center min-h-screen bg-white text-black sm:items-center sm:pt-0" role="main">
            <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center pt-8 sm:justify-start sm:pt-0">
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">
                        404                    </h1>
...
```

Para ver como o `artisan` gera o `QuartoController` do zero, rodei o comando numa cópia do projeto. Na cópia apaguei o controller antes; o projeto real não foi alterado:

```bash
php artisan make:controller QuartoController
```
```text

 INFO Controller [app/Http/Controllers/QuartoController.php] created successfully. 

```


![Detalhe do quarto](prints/a08-quarto-detalhe.png)

![Quarto 404](prints/a08-quarto-404.png)

### Perguntas

**1. Como o polimorfismo aparece na view?**
A view `quartos/index.blade.php` chama `calcularDiaria()`, `getTipo()` e `descrever()` em todos os quartos, sem saber a classe de cada um. Cada subclasse responde de um jeito, e a saída mostra isso:
- `QuartoSimples` usa a diária base: R$ 150,00.
- `QuartoDuplo` com vista para a serra soma R$ 30 (220 + 30 = R$ 250,00, quarto 2).
- `Suite` com hidromassagem soma R$ 80 e aplica 10% de taxa de serviço: (380 + 80) × 1,1 = R$ 506,00 (suíte 3).
- `QuartoDuplo` sem vista usa a diária base: R$ 180,00 (quarto 4).

É o mesmo método chamado em objetos diferentes, com resultados diferentes. Isso é o polimorfismo que vimos na Aula 03 de OO.

**2. O que o `abort(404)` faz?**
Ele lança uma `HttpException` com código 404, e o Laravel transforma isso na página de erro 404. Em `/quartos/99` a rota casou (99 é número), mas o controller não achou o quarto e chamou `abort(404)`. Por isso a resposta foi a página 404 padrão, e não a mensagem do fallback. O fallback só responde quando nenhuma rota casa com a URL.

**3. Qual o caminho de uma requisição até a resposta?**
1. O navegador pede `/quartos/1`.
2. O servidor entrega a requisição para `public/index.php`.
3. O kernel HTTP do Laravel (configurado em `bootstrap/app.php`) passa a requisição pelos middlewares.
4. O roteador procura a rota em `routes/web.php` e acha `QuartoController@show`.
5. O controller busca o quarto pelo número, usando o `CatalogoQuartos` e as classes de `app/Domain`.
6. O controller chama `view('quartos.show', ...)`, e o Blade compila a view e preenche o layout.
7. O Laravel devolve a resposta HTML com status 200.

## Atividade 09: Formulário de cadastro

### O que fiz
- Criei `quartos/create.blade.php`, com o formulário (número, diária, tipo, vista para a serra e hidromassagem), a diretiva `@csrf`, `old()` para manter os valores e `@error` para mostrar as mensagens.
- No `QuartoController@store` valido com `$request->validate([...])`: número inteiro maior que zero, diária numérica com mínimo de 0,01 e tipo que precisa ser `simples`, `duplo` ou `suite`. Também recuso número de quarto repetido.
- Guardo na sessão só dados simples (tipo, número, diária e o extra), com `session()->push('cadastrados', ...)`. Quando a lista é lida, `CatalogoQuartos::criar()` refaz os objetos.
- Depois do cadastro, redireciono para `/quartos` com a mensagem "Cadastro realizado!" (`->with('sucesso', ...)`).

Por que não guardei o objeto direto na sessão: em `config/session.php` o Laravel 13 tem `'serialization' => 'json'`. Assim, o objeto volta como array na requisição seguinte, e a lista quebrou com "Call to a member function getNumero() on array". A alternativa seria `'serialization' => 'php'`, mas o próprio arquivo de config avisa que isso pode abrir ataques de "gadget chain" se o `APP_KEY` vazar. Por isso preferi guardar dados simples e refazer os objetos.

### Saídas

Começo com uma sessão nova: apago o cookie `cookies.txt` e pego o token do formulário. O cookie guarda a sessão, e o `_token` vai no envio.

```bash
rm -f cookies.txt
curl -s -c cookies.txt -b cookies.txt http://127.0.0.1:8000/quartos/create | grep _token
```
```text
        <input type="hidden" name="_token" value="m7V1ySTtXzbEY3x8fjRvbdmxVcar8bn0rGSrjP6d" autocomplete="off">        <p>
```

Envio com os campos vazios (a). O servidor responde 302 para o formulário, e na página aparecem as mensagens de erro:

```bash
TOKEN=$(curl -s -c cookies.txt -b cookies.txt http://127.0.0.1:8000/quartos/create | grep -oP 'name="_token" value="\K[^"]+')
curl -s -i -c cookies.txt -b cookies.txt -X POST http://127.0.0.1:8000/quartos --data-urlencode "_token=$TOKEN" --data-urlencode "numero=" --data-urlencode "diaria=" --data-urlencode "tipo=" | grep -v "^Set-Cookie"
```
```text
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:02:55 GMT
Location: http://127.0.0.1:8000/quartos/create
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='http://127.0.0.1:8000/quartos/create'" />

        <title>Redirecting to http://127.0.0.1:8000/quartos/create</title>
    </head>
    <body>
        Redirecting to <a href="http://127.0.0.1:8000/quartos/create">http://127.0.0.1:8000/quartos/create</a>.
    </body>
</html>
```

```bash
curl -s -b cookies.txt -c cookies.txt http://127.0.0.1:8000/quartos/create | grep -E "class=\"erro\""
```
```text
             <span class="erro">The numero field is required.</span>         </p>
             <span class="erro">The diaria field is required.</span>         </p>
             <span class="erro">The tipo field is required.</span>         </p>
```

![Formulário](prints/a09-formulario.png)

Envio com a diária `abc` (numero=5, tipo=simples) (b). O erro aparece só no campo da diária:

```bash
TOKEN=$(curl -s -c cookies.txt -b cookies.txt http://127.0.0.1:8000/quartos/create | grep -oP 'name="_token" value="\K[^"]+')
curl -s -i -c cookies.txt -b cookies.txt -X POST http://127.0.0.1:8000/quartos --data-urlencode "_token=$TOKEN" --data-urlencode "numero=5" --data-urlencode "diaria=abc" --data-urlencode "tipo=simples" | grep -v "^Set-Cookie"
```
```text
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:02:55 GMT
Location: http://127.0.0.1:8000/quartos/create
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='http://127.0.0.1:8000/quartos/create'" />

        <title>Redirecting to http://127.0.0.1:8000/quartos/create</title>
    </head>
    <body>
        Redirecting to <a href="http://127.0.0.1:8000/quartos/create">http://127.0.0.1:8000/quartos/create</a>.
    </body>
</html>
```

```bash
curl -s -b cookies.txt -c cookies.txt http://127.0.0.1:8000/quartos/create | grep -E "class=\"erro\""
```
```text
             <span class="erro">The diaria field must be a number.</span>         </p>
```

![Formulário com a diária `abc` e a mensagem de erro](prints/a09-preco-abc.png)

Os valores digitados voltam para o formulário (`old()`):

```bash
TOKEN=$(curl -s -c cookies.txt -b cookies.txt http://127.0.0.1:8000/quartos/create | grep -oP 'name="_token" value="\K[^"]+')
curl -s -o /dev/null -w "%{http_code}\n" -c cookies.txt -b cookies.txt -X POST http://127.0.0.1:8000/quartos --data-urlencode "_token=$TOKEN" --data-urlencode "numero=5" --data-urlencode "diaria=abc" --data-urlencode "tipo=simples"
```
```text
302
```

```bash
curl -s -b cookies.txt -c cookies.txt http://127.0.0.1:8000/quartos/create | grep -E "name=\"(numero|diaria)\"|selected"
```
```text
                <input type="number" name="numero" value="5" min="1">
                <input type="number" name="diaria" value="abc" step="0.01" min="0.01">
                    <option value="simples" selected>Simples</option>
```

![Erros de validação](prints/a09-erros-validacao.png)

Envio válido (c): numero=5, diaria=180.50, tipo=duplo, com vista para a serra. Redireciona para `/quartos`, e a lista mostra a mensagem e o quarto novo:

```bash
TOKEN=$(curl -s -c cookies.txt -b cookies.txt http://127.0.0.1:8000/quartos/create | grep -oP 'name="_token" value="\K[^"]+')
curl -s -i -c cookies.txt -b cookies.txt -X POST http://127.0.0.1:8000/quartos --data-urlencode "_token=$TOKEN" --data-urlencode "numero=5" --data-urlencode "diaria=180.50" --data-urlencode "tipo=duplo" --data-urlencode "vista_para_serra=1" | grep -v "^Set-Cookie"
```
```text
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:02:55 GMT
Location: http://127.0.0.1:8000/quartos
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='http://127.0.0.1:8000/quartos'" />

        <title>Redirecting to http://127.0.0.1:8000/quartos</title>
    </head>
    <body>
        Redirecting to <a href="http://127.0.0.1:8000/quartos">http://127.0.0.1:8000/quartos</a>.
    </body>
</html>
```

```bash
curl -s -b cookies.txt -c cookies.txt http://127.0.0.1:8000/quartos | grep -E "alerta-sucesso|<td>5 \(|Quarto duplo 5|R[$] 210"
```
```text
                    <p class="alerta-sucesso">Cadastro realizado!</p>
                    <td>5 (Duplo)</td>
                    <td>Quarto duplo 5: cama de casal, com vista para a serra</td>
                        R$ 210,50
```

![Sucesso](prints/a09-sucesso.png)

Formulário sem a diretiva `@csrf`. Depois dessa captura coloquei o `@csrf` de volta e confirmei que ele aparece uma vez no arquivo. Antes de medir, limpei o cache de views e esperei o `artisan serve` recarregar o arquivo, porque ele demorava alguns segundos para servir a versão nova:

**curl -s -b jar -c jar http://127.0.0.1:8000/quartos/create | grep -n -i -E '_token|<form|csrf'**

```text
25:    <form method="POST" action="http://127.0.0.1:8000/quartos">
```

Sem o `_token` no HTML, o envio foi recusado:

**curl -i -b jar -c jar -X POST http://127.0.0.1:8000/quartos --data-urlencode tipo=simples --data-urlencode numero=10 --data-urlencode diaria=150**

```text
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 23:57:34 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Page Expired</title>
...
```

Sem o `@csrf` o formulário deixa de ter o campo escondido `_token`, então o POST chega sem token. O middleware de CSRF do Laravel (`PreventRequestForgery`) recusou a requisição do curl com 419 Page Expired. Coloquei o `@csrf` de volta e o campo `_token` voltou ao formulário.

![Cadastro sem `@csrf` feito no navegador, com a mensagem "Cadastro realizado!"](prints/a09-sem-csrf-navegador.png)

Mas no navegador o cadastro passou mesmo sem o `@csrf`. Fiz isso numa cópia do projeto, com a diretiva removida, preenchendo número 101, diária 250,50 e tipo duplo. O formulário não tinha `_token`, e a página voltou para a lista com "Cadastro realizado!". Isso acontece porque, no Laravel 13, o middleware `PreventRequestForgery` não depende só do token: antes de checar o token, o método `hasValidOrigin()` lê o cabeçalho `Sec-Fetch-Site`, e se ele for `same-origin` a requisição passa. O navegador manda esse cabeçalho sozinho nos envios de formulário do mesmo site. O curl não manda, por isso continua dando 419. O `same-site` só passaria se `allowSameSite` estivesse ligado, e por padrão ele está desligado.

Para confirmar, testei com curl, adicionando o cabeçalho na mão:

**curl -s -i -X POST http://127.0.0.1:8000/mensagem | head -1**

```text
HTTP/1.1 419 unknown status
```

**curl -s -i -X POST http://127.0.0.1:8000/mensagem -H "Sec-Fetch-Site: same-origin" | head -12** (sem as linhas `Set-Cookie`)

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:05:06 GMT

Mensagem recebida
```

**curl -s -i -X POST http://127.0.0.1:8000/mensagem -H "Sec-Fetch-Site: cross-site" | head -1**

```text
HTTP/1.1 419 unknown status
```

Ou seja, a proteção continua bloqueando formulários vindos de outro site (`cross-site`), que é justamente o ataque que o CSRF quer evitar. Mesmo assim, eu manteria o `@csrf`: ele funciona em qualquer navegador e também em requisições que não mandam `Sec-Fetch-Site` (navegadores mais antigos, o curl, outros clientes).

### Perguntas

**1. Por que os campos continuam preenchidos depois do erro?**
Quando a validação falha, o `validate()` redireciona de volta e guarda os dados enviados na sessão (é o "withInput" automático). Na view, `old('numero')` lê esse valor de volta. No envio com diária `abc`, o campo `numero` voltou com `value="5"`, o tipo `simples` continuou selecionado (`selected`) e a diária voltou com `value="abc"` (saída do `grep` acima).

**2. Por que o store redireciona em vez de mostrar a página direto?**
É o padrão Post/Redirect/Get. Depois do POST, o servidor responde com um redirecionamento (`302 Found`, com `Location: http://127.0.0.1:8000/quartos`) e o navegador faz um GET. Se eu apertasse F5 depois do cadastro, o navegador repetiria o GET, e não o POST. Se a resposta do POST fosse a própria página, o F5 pediria para reenviar o formulário e o cadastro poderia ser duplicado.

**3. Por que os cadastros somem quando a sessão acaba?**
Porque quartos e reservas estão guardados só na sessão, e não em um banco de dados. A sessão tem prazo: o cookie `laravel-session` tem `Max-Age=7200`, ou seja, expira em 2 horas. Quando a sessão acaba, os dados guardados nela deixam de existir. Para guardar isso de forma permanente, a próxima aula vai usar banco de dados com Eloquent.

## Atividade 10: Resource routes e reservas

### O que fiz
- Criei `Route::resource('reservas', ReservaController::class)`, que gera as 7 rotas do CRUD de uma vez.
- Criei o `ReservaController` com `index`, `create`, `store`, `show` e `destroy`. Os métodos `edit` e `update` existem, mas chamam `abort(404)`, porque a edição não entrou no escopo desta aula.
- Uma reserva é um `Reserva` com um `Quarto` e pelo menos um `Hospede`. O primeiro hóspede é o responsável e precisa ser maior de idade. As reservas ficam na sessão, do mesmo jeito que os quartos.
- Criei as views `reservas/index`, `reservas/create` e `reservas/show`. Na lista, o botão Excluir é um formulário com `@csrf` e `@method('DELETE')`.

### Saídas

Rotas geradas pelo resource:

**php artisan route:list --name=reservas**

```text
 GET|HEAD reservas .. reservas.index › ReservaController@index
 POST reservas .. reservas.store › ReservaController@store
 GET|HEAD reservas/create . reservas.create › ReservaController@create
 GET|HEAD reservas/{reserva} .. reservas.show › ReservaController@show
 PUT|PATCH reservas/{reserva} reservas.update › ReservaController@upda…
 DELETE reservas/{reserva} reservas.destroy › ReservaController@des…
 GET|HEAD reservas/{reserva}/edit reservas.edit › ReservaController@e…

 Showing [7] routes
```

Lista vazia (sessão nova, cookie `cookies-reservas.txt`, apagado antes):

```bash
rm -f cookies-reservas.txt
curl -s -b cookies-reservas.txt -c cookies-reservas.txt http://127.0.0.1:8000/reservas | grep -E "Nenhuma reserva|alerta-sucesso"
```
```text
                    <td colspan="4">Nenhuma reserva cadastrada.</td>
```

Para cadastrar, pego o token da página `/reservas/create` e envio todos os campos do formulário (nomes conferidos em `resources/views/reservas/create.blade.php` e nas regras de `ReservaController@store`):

```bash
TOKEN=$(curl -s -c cookies-reservas.txt -b cookies-reservas.txt http://127.0.0.1:8000/reservas/create | grep -oP 'name="_token" value="\K[^"]+')
curl -s -i -c cookies-reservas.txt -b cookies-reservas.txt -X POST http://127.0.0.1:8000/reservas --data-urlencode "_token=$TOKEN" --data-urlencode "hospede_nome=Ana Lima" --data-urlencode "hospede_cpf=123.456.789-00" --data-urlencode "hospede_idade=30" --data-urlencode "quarto_numero=2" --data-urlencode "data_entrada=2027-03-10" --data-urlencode "diarias=3" | grep -v "^Set-Cookie"
```
```text
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:02:55 GMT
Location: http://127.0.0.1:8000/reservas
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='http://127.0.0.1:8000/reservas'" />

        <title>Redirecting to http://127.0.0.1:8000/reservas</title>
    </head>
    <body>
        Redirecting to <a href="http://127.0.0.1:8000/reservas">http://127.0.0.1:8000/reservas</a>.
    </body>
</html>
```

Lista com a reserva:

```bash
curl -s -b cookies-reservas.txt -c cookies-reservas.txt http://127.0.0.1:8000/reservas | grep -E "alerta-sucesso|<td>Ana|R[$] 825|reservas/0\""
```
```text
                    <p class="alerta-sucesso">Reserva cadastrada!</p>
                    <td>Ana Lima</td>
                    <td>R$ 825,00</td>
                        <a href="http://127.0.0.1:8000/reservas/0">Detalhes</a>
                        <form method="POST" action="http://127.0.0.1:8000/reservas/0" style="display:inline">
```

![Lista de reservas](prints/a10-reservas.png)

Detalhe da reserva. O id na URL é a posição na lista (`0`), e não o código da reserva (`#1`):

```bash
curl -i -s -b cookies-reservas.txt -c cookies-reservas.txt http://127.0.0.1:8000/reservas/0 | grep -v "^Set-Cookie" | head -12
```
```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:02:55 GMT

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
```

```bash
curl -s -b cookies-reservas.txt -c cookies-reservas.txt http://127.0.0.1:8000/reservas/0 | grep -E "<h2>|<li>|<h3>"
```
```text
            <h2>Reserva #1</h2>
        <li>Quarto: 2 (Duplo)</li>
        <li>Entrada: 10/03/2027 | Saída: 13/03/2027</li>
        <li>Diárias: 3</li>
        <li>Café por dia: R$ 25,00</li>
        <li>Total: R$ 825,00</li>
    <h3>Hóspedes</h3>
                    <li>Ana Lima | CPF ***.456.789-** | 30 anos</li>
```

![Detalhe da reserva](prints/a10-reserva-detalhe.png)

Exclusão enviada como POST com `_method=DELETE` e token:

```bash
TOKEN=$(curl -s -c cookies-reservas.txt -b cookies-reservas.txt http://127.0.0.1:8000/reservas/create | grep -oP 'name="_token" value="\K[^"]+')
curl -s -i -c cookies-reservas.txt -b cookies-reservas.txt -X POST http://127.0.0.1:8000/reservas/0 --data-urlencode "_token=$TOKEN" --data-urlencode "_method=DELETE" | grep -v "^Set-Cookie"
```
```text
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 03 Dec 2026 00:02:55 GMT
Location: http://127.0.0.1:8000/reservas
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='http://127.0.0.1:8000/reservas'" />

        <title>Redirecting to http://127.0.0.1:8000/reservas</title>
    </head>
    <body>
        Redirecting to <a href="http://127.0.0.1:8000/reservas">http://127.0.0.1:8000/reservas</a>.
    </body>
</html>
```

Lista depois da exclusão:

```bash
curl -s -b cookies-reservas.txt -c cookies-reservas.txt http://127.0.0.1:8000/reservas | grep -E "alerta-sucesso|Nenhuma reserva"
```
```text
                    <p class="alerta-sucesso">Reserva excluída!</p>
                    <td colspan="4">Nenhuma reserva cadastrada.</td>
```

![Lista de reservas depois da exclusão](prints/a10-exclusao.png)

Exclusão com DELETE direto, sem token e sem cookie:

```bash
curl -i -s -X DELETE http://127.0.0.1:8000/reservas/0 | grep -v "^Set-Cookie" | head -12
```
```text
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
date: Thu, 03 Dec 2026 00:02:55 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
```

```bash
curl -s -X DELETE http://127.0.0.1:8000/reservas/0 | grep -i "<title>"
```
```text
        <title>Page Expired</title>
```

Para ver como o `artisan` gera o `ReservaController` do zero, rodei o comando numa cópia do projeto, apagando antes o controller da cópia (o projeto real não foi alterado):

```bash
php artisan make:controller ReservaController --resource
```
```text

 INFO Controller [app/Http/Controllers/ReservaController.php] created successfully. 

```

### Perguntas

**1. Monte a tabela de rotas com o que o route:list mostrou.**

| Método | URI | Nome | Método do controller | Para que serve |
|---|---|---|---|---|
| `GET\|HEAD` | `/reservas` | `reservas.index` | `index` | lista as reservas |
| `GET\|HEAD` | `/reservas/create` | `reservas.create` | `create` | formulário de nova reserva |
| `POST` | `/reservas` | `reservas.store` | `store` | grava a nova reserva |
| `GET\|HEAD` | `/reservas/{reserva}` | `reservas.show` | `show` | mostra os detalhes de uma reserva |
| `GET\|HEAD` | `/reservas/{reserva}/edit` | `reservas.edit` | `edit` | formulário de edição (responde 404 nesta aula) |
| `PUT\|PATCH` | `/reservas/{reserva}` | `reservas.update` | `update` | atualização (responde 404 nesta aula) |
| `DELETE` | `/reservas/{reserva}` | `reservas.destroy` | `destroy` | exclui a reserva |

**2. O que é method spoofing e onde eu usei?**
O HTML só consegue enviar GET e POST num formulário. Para simular um DELETE, coloco `@method('DELETE')` dentro do formulário, que cria um campo oculto `_method=DELETE`. O Laravel lê esse campo e trata a requisição como DELETE. Na captura, o POST com `_method=DELETE` e o token excluiu a reserva e mostrou "Reserva excluída!".

**3. Por que o `curl -X DELETE` deu 419?**
Porque a requisição não tinha o token CSRF. O middleware de CSRF roda antes da rota `destroy`, e o DELETE altera dados, então ele exige o token, igual ao POST. Com o token, a exclusão funciona; sem ele, o Laravel recusa.

**4. Qual a vantagem das resource routes e qual cuidado eu tenho com elas?**
A vantagem é que uma linha gera 7 rotas, com nomes e convenção padronizados. Na atividade 09 precisei de duas linhas para duas ações; aqui uma linha cobre o CRUD inteiro, e dá para achar a ação pelo nome da rota.

O cuidado é que as rotas `edit` e `update` aparecem na tabela mesmo sem implementação de verdade. No meu `ReservaController` os dois métodos chamam `abort(404)`, então, pelo código, `GET /reservas/0/edit` e `PUT /reservas/0` devem responder 404 (testei: `GET /reservas/0/edit` deu 404 e `PUT /reservas/0` com `Sec-Fetch-Site: same-origin` também deu 404). A rota existe, mas a ação não faz nada útil. Por isso vale conferir o controller antes de achar que a funcionalidade está pronta. Outro cuidado: o id da URL é a posição na lista. Se eu excluo uma reserva, os índices são recalculados, então a URL de uma reserva pode mudar.
