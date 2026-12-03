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

