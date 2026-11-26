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
GET /perfil-json -> rota (web.php) -> closure -> array convertido em JSON pelo Laravel -> JSON 200

### Respostas
a) A primeira linha muda: /perfil-json responde `200 OK`, e /perfil-criado responde `201 Created`. O corpo é o mesmo, mas o 201 avisa que algo novo foi criado. Usei `response()->json([...], 201)` para mudar o status, já que a rota só devolvia um array o status padrão seria 200.

b) `true/false` do PHP viram `true/false` no JSON, sem aspas. O array de disciplinas virou `[ ]`, porque tem chaves numéricas de 0 até 2 (lista). O array de endereço virou `{ }`, porque as chaves são textos (`cidade` e `uf`), e o JSON chama isso de objeto. O Laravel decide pelo tipo das chaves, não pelo nome da variável.

c) Com `8.0`, o JSON saiu como `"media":8`, sem o `.0`. O JSON não tem separação entre inteiro e decimal, então o PHP escreve 8.0 como 8. Para manter o `.0` precisaria de uma opção extra do json_encode (JSON_PRESERVE_ZERO_FRACTION). Voltei o valor para 8.5 depois do teste.

## A03: Tabuada e idade

### Saídas

**curl.exe -i http://127.0.0.1:8000/tabuada/7**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:57:35 GMT

7 x 1 = 7<br>7 x 2 = 14<br>7 x 3 = 21<br>7 x 4 = 28<br>7 x 5 = 35<br>7 x 6 = 42<br>7 x 7 = 49<br>7 x 8 = 56<br>7 x 9 = 63<br>7 x 10 = 70<br>
```

**curl.exe -i http://127.0.0.1:8000/tabuada/sete**
```
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:57:35 GMT
Content-Type: text/html; charset=utf-8

<!doctype html>
```

**curl.exe -i http://127.0.0.1:8000/idade/2005**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:57:35 GMT

Quem nasceu em 2005 tem ou vai fazer 21 anos em 2026.
```

**curl.exe -i http://127.0.0.1:8000/idade/dois-mil**
```
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:57:35 GMT
Content-Type: text/html; charset=utf-8

<!doctype html>
```

**curl.exe -i http://127.0.0.1:8000/boas-vindas-turma**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:57:36 GMT

Bem-vinda, turma de ADS!
```

**curl.exe -i http://127.0.0.1:8000/boas-vindas-turma/Redes**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:57:36 GMT

Bem-vinda, turma de Redes!
```

### Caminho da requisição
GET /tabuada/7 -> rota (web.php) com whereNumber -> closure com for de 1 a 10 -> texto com `<br>` -> HTML 200

### Respostas
a) Na tabuada, a página que apareceu foi a de 404 (Página não encontrada), que é a view erro404. Quem respondeu foi a rota fallback, a última do web.php. O whereNumber não aceita "sete", então a rota da tabuada nem roda e a requisição cai no fallback.

b) Sem o whereNumber, `/tabuada/sete` chega na closure. Aí o `$numero * $i` tenta multiplicar uma palavra por um número, e o PHP 8 lança um TypeError ("Unsupported operand types: string * int"). Com APP_DEBUG=true a página mostra o erro com status 500. Coloquei o whereNumber de volta depois do teste. Ele existe para barrar essa entrada antes da closure.

c) O `?` em `{turma?}` deixa o segmento opcional, então `/boas-vindas-turma` funciona sem nada depois. Quando o segmento falta, a closure é chamada sem argumento e o valor padrão `'ADS'` é o que entra. Sem esse padrão, a closure exige o parâmetro e o PHP lança um ArgumentCountError ("Too few arguments"), com status 500. Devolvi o padrão depois do teste.

## A04: Status e redirecionamentos

### Saídas

**curl.exe -i http://127.0.0.1:8000/admin**
```
HTTP/1.1 403 Forbidden
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:58:18 GMT
Content-Type: text/html; charset=utf-8

Área restrita
```

**curl.exe -i http://127.0.0.1:8000/em-breve**
```
HTTP/1.1 503 Service Unavailable
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:58:18 GMT
Content-Type: text/html; charset=utf-8

Página em construção
```

**curl.exe -i http://127.0.0.1:8000/loja**
```
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:58:18 GMT
Location: /feira
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
```
Location destacada: `Location: /feira`

**curl.exe -i http://127.0.0.1:8000/produtos-antigos**
```
HTTP/1.1 301 Moved Permanently
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Date: Thu, 26 Nov 2026 01:58:18 GMT
Location: /produtos
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
```
Location destacada: `Location: /produtos`

**curl.exe -i -L http://127.0.0.1:8000/loja**
```
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:58:18 GMT
Location: /feira
Content-Type: text/html; charset=utf-8



HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:58:18 GMT

<!doctype html>
```

### Caminho da requisição
GET /loja -> rota (web.php) com Route::redirect -> 302 com Location: /feira -> navegador faz nova requisição para /feira -> 200

### Respostas
a) /admin responde 403 Forbidden, /em-breve responde 503 Service Unavailable, /loja responde 302 Found e /produtos-antigos responde 301 Moved Permanently. Nos dois redirecionamentos, a linha que manda o navegador para outro endereço é a `Location`.

b) No navegador, /admin mostra só o texto "Área restrita", parecendo uma página normal. Para provar que foi erro, abriria o DevTools (F12), na aba Network (Rede), recarregaria a página e mostraria a coluna Status com 403 na linha de /admin.

c) O navegador fez duas requisições. A primeira foi para /loja, que devolveu 302 com `Location: /feira`, e a segunda foi para /feira, que devolveu 200. O `curl.exe -i` mostrou só uma porque não segue redirecionamentos por padrão. O `-L` faz o curl seguir o Location, por isso aparecem as duas.

d) Use 301 quando o endereço mudou para sempre, como /produtos-antigos indo para /produtos na Feira Digital: o navegador e os buscadores guardam o novo endereço. Use 302 quando o desvio é temporário, como /loja indo para /feira durante a promoção de fim de ano: o navegador não guarda, e a loja pode voltar depois.

## A05: O cardápio da feira

### Saídas

Teste 1: com os 3 pratos (antes da Panelada)

**curl.exe -i http://127.0.0.1:8000/cardapio**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:58:52 GMT

<main>    <h1>Cardápio</h1>
<p>Pratos hoje: 3</p>
<li>Baião de dois - R$ 18,00</li>
<li>Tapioca de queijo - R$ 8,50</li>
<li>Cuscuz com ovo - R$ 7,00</li>
```

Teste 2: com `$pratos = []`

**curl.exe -i http://127.0.0.1:8000/cardapio**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:58:52 GMT

<main>    <h1>Cardápio</h1>
<p>Pratos hoje: 0</p>
<li>Cardápio do dia ainda não definido.</li>
```

Teste 3: com a Panelada (`<b>Panelada</b>`)

**curl.exe -i http://127.0.0.1:8000/cardapio**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Thu, 26 Nov 2026 01:58:52 GMT

<main>    <h1>Cardápio</h1>
<p>Pratos hoje: 4</p>
<li>Baião de dois - R$ 18,00</li>
<li>Tapioca de queijo - R$ 8,50</li>
<li>Cuscuz com ovo - R$ 7,00</li>
<li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 22,00</li>
```

Trecho do código-fonte (equivale ao Ctrl+U), com `curl -s http://127.0.0.1:8000/cardapio | grep Panelada`:
```
<li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 22,00</li>
```

### Caminho da requisição
GET /cardapio -> rota (web.php) com ->name('cardapio') -> closure monta $pratos -> view cardapio (estende layouts.app) -> HTML 200

### Respostas
a) O caminho é: GET /cardapio, a rota em routes/web.php com o nome `cardapio`, a closure que monta o array de pratos, a view `cardapio` que estende o layout `app`, e a resposta 200 em HTML.

b) A linha no código-fonte ficou assim: `<li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 22,00</li>`. Não ficou em negrito porque o `{ }` do Blade passa o texto pelo htmlspecialchars, que troca `<` por `&lt;` e `>` por `&gt;`. O navegador lê isso como texto e não como tag. Isso protege o site contra XSS: se alguém cadastrasse um nome com `<script>`, o código apareceria como texto e não rodaria no navegador de quem visita.

c) O Blade juntou três arquivos: `cardapio.blade.php` (o conteúdo da página, com o h1, a contagem e a lista), `layouts/app.blade.php` (a estrutura HTML, o CSS e o `@yield` que recebe o conteúdo) e `partials/menu.blade.php` (o menu, incluído pelo `@include`). O HTML final é a soma dos três.

## A06: Menu completo e rotas com nome

### Saídas

**php artisan route:list --except-vendor**
```
 GET|HEAD / .. home › routes/web.php:6
 GET|HEAD admin .. routes/web.php:76
 GET|HEAD boas-vindas-turma/{turma?} .. routes/web.php:72
 GET|HEAD cardapio-do-dia .. cardapio › routes/web.php:88
 GET|HEAD cartao .. routes/web.php:32
 GET|HEAD contato .. contato › routes/web.php:14
 GET|HEAD em-breve .. routes/web.php:80
 GET|HEAD feira .. feira › routes/web.php:18
 GET|HEAD idade/{ano} .. routes/web.php:66
 ANY loja .. Illuminate\Routing › RedirectController
 GET|HEAD meu-nome .. routes/web.php:28
 GET|HEAD perfil-criado .. routes/web.php:47
 GET|HEAD perfil-json .. routes/web.php:36
 GET|HEAD produtos .. produtos.index › ProdutoController@index
 ANY produtos-antigos .. Illuminate\Routing › RedirectController
 GET|HEAD produtos/{id} .. produtos.show › ProdutoController@show
 GET|HEAD quem-somos .. sobre › routes/web.php:10
 GET|HEAD tabuada/{numero} .. routes/web.php:58
 GET|HEAD {fallbackPlaceholder} .. routes/web.php:99

 Showing [19] routes
```

**curl.exe -i http://127.0.0.1:8000/** (com `route('sobree')` no menu)
```
HTTP/1.1 500 Internal Server Error
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: text/html; charset=utf-8
<!doctype html> ... <title>Laravel</title> ...
```

**curl.exe -i http://127.0.0.1:8000/produtos** (com `route('sobree')` no menu)
```
HTTP/1.1 500 Internal Server Error
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: text/html; charset=utf-8
```

Mensagem no `storage/logs/laravel.log`:
```
Symfony\Component\Routing\Exception\RouteNotFoundException: Route [sobree] not defined.
```
(a Ignition mostra o mesmo texto dentro de uma ViewException, com o caminho `partials/menu.blade.php`)

### Caminho da requisição
GET / -> rota (web.php) -> view home -> layouts/app -> @include partials/menu -> route('sobree') -> RouteNotFoundException -> 500

### Respostas
a) Pelo route:list, as rotas com controller são `produtos.index` (ProdutoController@index) e `produtos.show` (ProdutoController@show). As redirecionadoras `loja` e `produtos-antigos` aparecem como `Illuminate\Routing › RedirectController`, e o resto aparece com `routes/web.php:linha`, ou seja, closure. Nesta versão do Laravel a coluna Action não escreve a palavra "Closure": ela mostra o arquivo e a linha. Por isso sei que é closure quando a coluna aponta para o web.php, e controller quando aparece `Classe@método`.

b) Porque o link é montado pelo nome da rota, não pelo endereço. Quando eu troquei `/sobre` por `/quem-somos` no web.php, o `route('sobre')` do menu passou a gerar `/quem-somos` sozinho. Nenhuma view tem o endereço escrito à mão.

c) A mensagem é `Route [sobree] not defined.` (Symfony\Component\Routing\Exception\RouteNotFoundException, embrulhada numa ViewException). O erro aparece em todas as páginas porque o menu está no layout `app`, e todas as views estendem esse layout. Quando o Blade monta o layout, ele inclui o menu e tenta gerar o link `sobree`, então a página quebra antes de terminar, mesmo que o conteúdo da página esteja certo. Por isso `/produtos` também deu 500, e a página Sobre nem foi acessada. Corrigi trocando de volta para `route('sobre')`.

## A07: Do closure ao controller

### Saídas

**Antes (closure em routes/web.php, copiado da A05)**
```php
Route::get('/cardapio-do-dia', function () {
    $pratos = [
        ['nome' => 'Baião de dois', 'preco' => 18.0],
        ['nome' => 'Tapioca de queijo', 'preco' => 8.5],
        ['nome' => 'Cuscuz com ovo', 'preco' => 7.0],
        ['nome' => '<b>Panelada</b>', 'preco' => 22.0],
    ];

    return view('cardapio', ['pratos' => $pratos]);
})->name('cardapio');
```

**Depois (web.php)**
```php
use App\Http\Controllers\CardapioController;
...
Route::get('/cardapio-do-dia', [CardapioController::class, 'index'])->name('cardapio');
```

**curl.exe -i http://127.0.0.1:8000/cardapio-do-dia (antes)**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
...
    <main>    <h1>Cardápio</h1>
    <p>Pratos hoje: 4</p>
                    <li>Baião de dois - R$ 18,00</li>
                    <li>Tapioca de queijo - R$ 8,50</li>
                    <li>Cuscuz com ovo - R$ 7,00</li>
                    <li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 22,00</li>
```

**curl.exe -i http://127.0.0.1:8000/cardapio-do-dia (depois)**
```
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.28
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
...
    <main>    <h1>Cardápio</h1>
    <p>Pratos hoje: 4</p>
                    <li>Baião de dois - R$ 18,00</li>
                    <li>Tapioca de queijo - R$ 8,50</li>
                    <li>Cuscuz com ovo - R$ 7,00</li>
                    <li>&lt;b&gt;Panelada&lt;/b&gt; - R$ 22,00</li>
```

Comparação com `diff` dos dois arquivos completos (sem as linhas Date e Set-Cookie, que mudam a cada requisição): nenhuma diferença, as respostas são idênticas.

### Caminho da requisição
GET /cardapio-do-dia -> rota (web.php) -> CardapioController@index -> view cardapio (estende layouts.app) -> HTML 200

### Respostas
a) O closure saiu do web.php. A rota agora só diz qual controller e qual método atender: `[CardapioController::class, 'index']`. O array de pratos foi para o método `private function pratos()` do `app/Http/Controllers/CardapioController.php`, e a chamada `view('cardapio', ...)` foi para o método `index()`. O `use` do controller entrou no topo do web.php. A página continua idêntica, por isso o diff deu zero.

b) O caminho é: GET /cardapio-do-dia, a rota no web.php, o `CardapioController@index`, a view `cardapio` (que usa o layout `app`) e a resposta 200 em HTML. Entrou o Controller, que faz o papel de intermediário: recebe a requisição, monta os dados e escolhe a view. A View continua sendo o Blade, e o Model ainda não apareceu porque os pratos continuam fixos no código.

c) Apaguei a linha `use App\Http\Controllers\CardapioController;` e acessei /cardapio-do-dia. A página deu `500 Internal Server Error`. O log mostra `ReflectionException: Class "CardapioController" does not exist`. Sem o `use`, o nome `CardapioController` fica sem o namespace `App\Http\Controllers`, então o Laravel procura uma classe global com esse nome, não acha, e não consegue criar o controller. Devolvi a linha depois do teste (o `git checkout` deixou o web.php igual ao commit).

d) A vantagem é separar as responsabilidades. O web.php fica só com o mapa de endereços, e a lógica fica no controller, onde dá para crescer sem bagunçar as rotas. Se amanhã o cardápio vier do banco, eu mexo no controller e a rota continua igual. Para o usuário nada muda, mas o código fica mais fácil de testar e de manter.

## A08: Estoque e categorias

### Saídas

**curl.exe -i http://127.0.0.1:8000/produtos**
```
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8
...
    <main>            <h1>Produtos</h1>
                <a href="http://127.0.0.1:8000/produtos/1">Queijo coalho</a>
                                    - Estoque: 12
                <a href="http://127.0.0.1:8000/produtos/2">Doce de leite</a>
                                    - Esgotado
                <a href="http://127.0.0.1:8000/produtos/3">Mel de abelha</a>
                                    - Estoque: 7
                <a href="http://127.0.0.1:8000/produtos/4">Requeijão de corte</a>
                                    - Estoque: 5
                <a href="http://127.0.0.1:8000/produtos/5">Rapadura</a>
                                    - Estoque: 20
```

**curl.exe -i http://127.0.0.1:8000/produtos/categoria/doces**
```
HTTP/1.1 200 OK
Content-Type: text/html; charset=utf-8
...
    <main>            <h1>Produtos: doces</h1>
                <a href="http://127.0.0.1:8000/produtos/2">Doce de leite</a>
                                    - Esgotado
                <a href="http://127.0.0.1:8000/produtos/5">Rapadura</a>
                                    - Estoque: 20
```

**curl.exe -i http://127.0.0.1:8000/produtos/categoria/frutas**
```
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
...
        <title>Not Found</title>
...
                    <h1 class="px-4 text-lg text-black border-r border-gray-400">
                        404                    </h1>
                    <div class="ml-4 text-lg text-black">
                        Not Found                    </div>
```

**curl.exe -i http://127.0.0.1:8000/produtos/categoria/123**
```
HTTP/1.1 404 Not Found
Content-Type: text/html; charset=utf-8
...
    <title>Página não encontrada - Feira Digital</title>
    <a href="http://127.0.0.1:8000/produtos">Produtos</a>
    ...
    <main>    <h1>Erro 404</h1>
    <p>A página que você procurou não existe.</p>
```

Diferença dos corpos: o de `frutas` é a página padrão do Laravel ("Not Found", sem menu e sem o layout do site). O de `123` é a view `erro404`, com o menu e o layout da Feira Digital.

### Caminho da requisição
GET /produtos/categoria/frutas -> rota (web.php) -> ProdutoController@categoria -> array_filter não acha nada -> abort(404) -> página padrão "Not Found"

GET /produtos/categoria/123 -> nenhuma rota de categoria casa (whereAlpha não aceita número) -> Route::fallback -> view erro404 com status 404

### Respostas
a) Em `frutas` quem deu o 404 foi o `abort(404)` dentro do método `categoria()`, porque o filtro não achou nenhum produto dessa categoria. Apareceu a página padrão do Laravel. Em `123` quem deu o 404 foi o `Route::fallback`, porque a rota com `whereAlpha` não bate com números e nenhuma outra rota serve. Apareceu a minha view `erro404`, com o menu do site.

b) O `array_filter` mantém as chaves originais, então sobram os índices 2 e 5 no resultado. Isso é bom porque a lista usa `route('produtos.show', $id)` com o `$id` do array. Como o link continua apontando para `/produtos/2` e `/produtos/5`, ele abre o produto certo. Se eu usasse `array_values`, o "Doce de leite" viraria o índice 0 e o link quebraria.

c) A view `produtos.index` recebe um array `$produtos` e, opcionalmente, `$categoria`. O `index()` passa só `$produtos`, e o `categoria()` passa `$produtos` filtrado mais `$categoria`. A view não sabe de onde vieram os dados. O `@isset ($categoria)` decide só o título, então a mesma view serve para as duas rotas sem repetir o HTML.

## A09: Um produto em JSON

### Saídas

**curl.exe -i http://127.0.0.1:8000/produtos/2/json**
```
HTTP/1.1 200 OK
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: application/json

{"id":2,"nome":"Doce de leite","preco":18.5,"descricao":"Doce de leite cremoso de fazenda.","categoria":"doces","estoque":0}
```

**curl.exe -i http://127.0.0.1:8000/produtos/99/json**
```
HTTP/1.1 404 Not Found
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: application/json

{"erro":"Produto 99 n\u00e3o encontrado"}
```

**curl.exe -i http://127.0.0.1:8000/produtos/abc/json**
```
HTTP/1.1 404 Not Found
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: text/html; charset=utf-8

(corpo HTML, trechos relevantes)
    <title>Página não encontrada - Feira Digital</title>
    <main>    <h1>Erro 404</h1>
    <p>A página que você procurou não existe.</p>
```

**curl.exe -i http://127.0.0.1:8000/xyz (404 do fallback, para comparar)**
```
HTTP/1.1 404 Not Found
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
Content-Type: text/html; charset=utf-8

(corpo HTML, trechos relevantes)
    <title>Página não encontrada - Feira Digital</title>
    <main>    <h1>Erro 404</h1>
    <p>A página que você procurou não existe.</p>
```

### Caminho da requisição
GET /produtos/2/json -> rota (web.php, whereNumber) -> ProdutoController@showJson -> response()->json(...) -> JSON 200

### Respostas
a) O produto 2 voltou com 200 e `Content-Type: application/json`, com o campo `id` na frente. O 99 deu 404 também em JSON, com `{"erro":"Produto 99 não encontrado"}` (o Laravel escreve o "ã" como \u00e3, que é o mesmo texto em JSON). O `/produtos/abc/json` deu 404 em `text/html`, porque `whereNumber` não aceita letras, então nenhuma rota casou e caiu no fallback, que devolve a view `erro404`. Ou seja: o 404 do item 3 é JSON e o de `abc` é HTML.

b) Quem vai ler essa resposta é um programa (um JavaScript, um app, outro sistema), que espera JSON. Se eu usasse `abort(404)`, o programa receberia uma página HTML e não teria um campo `erro` para mostrar ou tratar. Com o JSON, o cliente lê a mensagem e decide o que fazer, sem precisar interpretar HTML.

c) O caminho é: GET /produtos/2/json -> rota no web.php (com `whereNumber`) -> `ProdutoController@showJson` -> `response()->json(...)` -> JSON com 200. A view ficou de fora porque essa rota não tem HTML para montar: ela só devolve dados, e o Laravel transforma o array em JSON direto.

## A10: Inscrição de produtores

### Saídas

**Teste (a): enviar vazio (curl com cookie jar, GET -> POST -> GET)**
```
POST /inscricao
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/inscricao

GET /inscricao (após o redirect)
HTTP/1.1 200 OK
            <label>Nome: <input type="text" name="nome" value=""></label>
             <span>The nome field is required.</span>
            <label>Email: <input type="text" name="email" value=""></label>
             <span>The email field is required.</span>
            <label>Produto: <input type="text" name="produto" value=""></label>
             <span>The produto field is required.</span>
            <label>Quantidade: <input type="text" name="quantidade" value=""></label>
             <span>The quantidade field is required.</span>
            <label>Telefone: <input type="text" name="telefone" value=""></label>
```

**Teste (b): nome "Ana Souza", email válido, produto "Mel", quantidade 0, telefone 123**
```
POST /inscricao
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/inscricao

GET /inscricao (após o redirect)
HTTP/1.1 200 OK
            <label>Nome: <input type="text" name="nome" value="Ana Souza"></label>
            <label>Email: <input type="text" name="email" value="ana@exemplo.com"></label>
            <label>Produto: <input type="text" name="produto" value="Mel"></label>
            <label>Quantidade: <input type="text" name="quantidade" value="0"></label>
             <span>The quantidade field must be at least 1.</span>
            <label>Telefone: <input type="text" name="telefone" value="123"></label>
             <span>The telefone field must be 11 digits.</span>
```

**Teste (c): Davi Maciel / davi@exemplo.com / Mel de abelha / 5 / 85999998888**
```
POST /inscricao
HTTP/1.1 302 Found
Location: http://127.0.0.1:8000/inscricao

GET /inscricao (após o redirect)
HTTP/1.1 200 OK
            <p><strong>Inscrição recebida: Davi Maciel vai trazer 5 de Mel de abelha.</strong></p>
            <label>Nome: <input type="text" name="nome" value=""></label>
```

**Teste (d): @csrf removido da view, GET e POST com cookie jar, sem _token**
```
GET /inscricao (sem @csrf)
grep -c '_token' -> 0 (o formulário não tem input _token)

POST /inscricao (com cookie, sem _token)
HTTP/1.1 419 unknown status
<title>Page Expired
```
Obs.: na primeira tentativa o formulário ainda trazia o `_token`, porque o Blade reaproveitou a view compilada. Rodei `php artisan view:clear` e refiz o teste. A view foi devolvida com `@csrf` depois (git checkout).

**curl.exe -i -X POST http://127.0.0.1:8000/inscricao (depois de devolver o @csrf)**
```
HTTP/1.1 419 unknown status
Connection: close
X-Powered-By: PHP/8.4.28
Cache-Control: no-cache, private
date: Thu, 26 Nov 2026 02:03:20 GMT
Content-Type: text/html; charset=utf-8
```

**@csrf gerado pela view (curl -s ... | grep _token)**
```
        <input type="hidden" name="_token" value="C1Eq9fWH3RgUmVSRUCpolTyleOXYWRp3zzjLMI0p" autocomplete="off">
```

### Caminho da requisição
Teste (c): clique em Enviar -> POST /inscricao (com _token) -> InscricaoController@store valida -> passa -> redirect 302 para /inscricao -> GET /inscricao -> InscricaoController@create -> view inscricao com a mensagem da sessão -> 200. São 2 requisições depois do envio (POST e GET do redirect). Contando a GET que trouxe o formulário, são 3.

### Respostas
a) As mensagens vieram em inglês, do jeito padrão do Laravel: "The nome field is required." etc. No teste (a) os campos ficaram vazios, porque eu não tinha digitado nada. No teste (b) os valores digitados continuaram nos campos (Ana Souza, ana@exemplo.com, Mel, 0, 123). Quem fez isso foi a diretiva `old('campo')` dentro do `value=""` de cada input. Os campos que estavam certos (nome, email, produto) não mostraram erro, mas o old() manteve o valor.

b) A saída do teste (d) foi `419 Page Expired`. O `@csrf` coloca um input hidden `name="_token"` no formulário, com um token ligado à sessão. Quando o POST chega, o Laravel compara esse token com o da sessão. Na minha simulação eu tirei o `@csrf`, então o POST foi sem token e o Laravel recusou com 419. No terminal, o `curl -X POST` também não tem o token (ele não carregou a página, então não viu o formulário), por isso dá 419 mesmo com o `@csrf` na view. Obs.: fiz o teste (d) com curl e cookie jar, não com um navegador de verdade.

c) Já respondi no caminho acima: o clique em Enviar gera um POST, o store() valida e redireciona com 302 para /inscricao, e o navegador faz um GET nesse endereço. A mensagem "Inscrição recebida" está na sessão, e aparece no GET, com status 200.

d) O store() redireciona para não deixar o último pedido do navegador ser um POST. Esse padrão se chama Post/Redirect/Get. Se o store() devolvesse a view direto, a última requisição seria um POST, e ao apertar F5 o navegador pediria para reenviar o formulário. Isso cadastraria a inscrição de novo. Com o redirect, o F5 só repete um GET, e a inscrição não é duplicada.
