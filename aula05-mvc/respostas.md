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

