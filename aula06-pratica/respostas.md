# Aula 06: Laravel na prática
Nome: Davi Maciel

## A01: Meu cartão de visita

### Saídas

**curl.exe -i http://127.0.0.1:8000/meu-nome**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:55:55 GMT

Meu nome é Davi Maciel e estudo ADS no IFCE.
```

**curl.exe -i http://127.0.0.1:8000/cartao**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:55:55 GMT

<h2>Davi Maciel</h2><p>4º semestre de ADS</p><ul><li>Programação</li><li>Música</li><li>Jogos</li></ul>
```

**curl.exe -i http://127.0.0.1:8000/meu-nome/**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:55:55 GMT

Meu nome é Davi Maciel e estudo ADS no IFCE.
```

**curl.exe -i http://127.0.0.1:8000/Meu-Nome**
```
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:55:55 GMT
Content-Type: text/html; charset=utf-8

<!doctype html>
```

### Caminho da requisição
GET /cartao -> rota (web.php) -> closure -> HTML 200

### Respostas
a) As duas vêm com `Content-Type: text/html; charset=utf-8`. Esse cabeçalho não depende do conteúdo: como a rota devolve uma string, o Laravel usa text/html por padrão. Ele não olha se tem tag ou não, então o texto puro de /meu-nome também sai como HTML.

b) /meu-nome/ funciona e devolve o mesmo texto, porque o Laravel ignora a barra no fim. /Meu-Nome dá 404: o caminho diferencia maiúsculas de minúsculas, e a rota foi cadastrada como /meu-nome.

c) O caminho é: GET /cartao, a rota em routes/web.php, a closure (função anônima) que devolve o HTML direto, e a resposta 200. Ficaram de fora o Model (não tem dados vindo do banco), a View (o HTML está escrito na própria rota, não num arquivo Blade) e o Controller (a lógica está na closure, não num controller).

## A02: Meu perfil em JSON

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_

## A03: Tabuada e idade

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_

## A04: Status e redirecionamentos

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_
d) _(responda aqui)_

## A05: O cardápio da feira

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_

## A06: Menu completo e rotas com nome

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_

## A07: Do closure ao controller

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_
d) _(responda aqui)_

## A08: Estoque e categorias

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_

## A09: Um produto em JSON

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_

## A10: Inscrição de produtores

### Saídas
```
(cole aqui a saída do curl.exe -i)
```

### Caminho da requisição
_(ex.: GET /cartao -> rota (web.php) -> closure -> HTML 200)_

### Respostas
a) _(responda aqui)_
b) _(responda aqui)_
c) _(responda aqui)_
d) _(responda aqui)_

