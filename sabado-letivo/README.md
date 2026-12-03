# Sábado letivo (28/11/2026): do PHP ao Laravel com apoio de LLM

**Aluno(a):** Davi Maciel
**Tema:** 09 - Pousada
**Problema que o sistema resolve:** Organiza os quartos da pousada e mostra o preço de cada estadia conforme o tipo do quarto (simples, duplo ou suíte).
**Versão do Laravel:** Laravel Framework 13.45.0 (`php artisan --version`)

## Como rodar

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Classes do domínio (R02)

Pasta: `app/Domain/Pousada`

| Classe | Mãe ou filha | O que o método polimórfico faz nela |
|---|---|---|
| Quarto | mãe (abstrata) | declara `tipo()` e `calcularPreco(int $noites)` (sem implementar o cálculo) |
| QuartoSimples | filha | `calcularPreco`: diária × noites (tipo `simples`) |
| QuartoDuplo | filha | `calcularPreco`: diária × noites + R$ 30,00 de taxa de limpeza (tipo `duplo`) |
| Suite | filha | `calcularPreco`: diária × noites × 1,10, taxa de serviço de 10% (tipo `suíte`) |

## Rotas (R10)

| Verbo | Endereço | Nome | Quem atende |
|---|---|---|---|
| GET | / | inicio | closure (routes/web.php) + view inicio |
| GET | /sobre | - | closure, devolve um texto |
| GET | /status | - | closure, devolve um array que vira JSON |
| GET | /simular/{noites} | - | closure, cria um QuartoSimples e devolve o texto com o preço |
| GET | /manutencao | - | closure, devolve "Sistema em manutenção" com 503 |
| GET | /inicio | - | Route::redirect, manda para / com 302 |
| GET | /quartos | quartos.index | QuartoController@index + view quartos.index |
| GET | /quartos/novo | quartos.create | QuartoController@create + view quartos.create |
| POST | /quartos | quartos.store | QuartoController@store (valida, cria, guarda na sessão e redireciona) |
| GET | /quartos/json | quartos.json | QuartoController@json (JSON com paraArray) |
| GET | /quartos/{indice} | quartos.show | QuartoController@show + view quartos.show (404 se não existir) |
| qualquer | (qualquer outro endereço) | - | Route::fallback, view nao-encontrada com 404 (sempre a última) |
