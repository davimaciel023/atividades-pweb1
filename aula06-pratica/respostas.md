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

**curl.exe -i http://127.0.0.1:8000/perfil-json**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: application/json

{"nome":"Davi Maciel","semestre":4,"media":8.5,"bolsista":false,"disciplinas":["Programa\u00e7\u00e3o Web I","Banco de Dados","Engenharia de Software"],"endereco":{"cidade":"Boa Viagem","uf":"CE"}}
```

**curl.exe -i http://127.0.0.1:8000/perfil-criado**
```
HTTP/1.1 201 Created
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: application/json

{"nome":"Davi Maciel","semestre":4,"media":8.5,"bolsista":false,"disciplinas":["Programa\u00e7\u00e3o Web I","Banco de Dados","Engenharia de Software"],"endereco":{"cidade":"Boa Viagem","uf":"CE"}}
```

**curl.exe -i http://127.0.0.1:8000/perfil-json (com media 8.0, teste temporário)**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: application/json

{"nome":"Davi Maciel","semestre":4,"media":8,"bolsista":false,"disciplinas":["Programa\u00e7\u00e3o Web I","Banco de Dados","Engenharia de Software"],"endereco":{"cidade":"Boa Viagem","uf":"CE"}}
```

### Caminho da requisição
GET /perfil-json -> rota (web.php) -> closure -> array convertido em JSON pelo Laravel -> HTML/JSON 200

### Respostas
a) A primeira linha muda: /perfil-json responde `200 OK`, e /perfil-criado responde `201 Created`. O corpo é o mesmo, mas o 201 avisa que algo novo foi criado. Usei `response()->json([...], 201)` para mudar o status, já que a rota só devolvia um array o status padrão seria 200.

b) `true/false` do PHP viram `true/false` no JSON, sem aspas. O array de disciplinas virou `[ ]`, porque tem chaves numéricas de 0 até 2 (lista). O array de endereço virou `{ }`, porque as chaves são textos (`cidade` e `uf`), e o JSON chama isso de objeto. O Laravel decide pelo tipo das chaves, não pelo nome da variável.

c) Com `8.0`, o JSON saiu como `"media":8`, sem o `.0`. O JSON não tem separação entre inteiro e decimal, então o PHP escreve 8.0 como 8. Para manter o `.0` precisaria de uma opção extra do json_encode (JSON_PRESERVE_ZERO_FRACTION). Voltei o valor para 8.5 depois do teste.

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

