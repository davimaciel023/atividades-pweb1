# Testes

## Roteiro de testes no terminal

Comando: `php teste.php`

```text
=== Teste 1: criar os quartos (herança) ===
OK, criados: Simples 101, Duplo 202, Suíte 301
Capacidades: simples=1, duplo=2, suíte=3

=== Teste 2: polimorfismo (o mesmo método, cada quarto do seu jeito) ===
- Quarto simples 101: uma cama de solteiro, ideal para quem viaja sozinho => diária R$ 120,00
- Quarto duplo 202: cama de casal, com vista para a serra => diária R$ 210,00
- Suíte 301: cama de casal e de solteiro, com hidromassagem, taxa de serviço de 10% => diária R$ 418,00

=== Teste 3: quarto com diária zero ===
OK, recusado: A diária do quarto 102 precisa ser maior que zero.

=== Teste 4: hóspede válido (CPF com pontuação) ===
OK, criado: Maria Souza, CPF guardado 12345678901, exibido ***.456.789-**

=== Teste 5: hóspede com CPF de 9 dígitos ===
OK, recusado: O CPF de José precisa ter 11 dígitos.

=== Teste 6: hóspede com idade negativa ===
OK, recusado: A idade de José precisa estar entre 0 e 120 anos.

=== Teste 7: hóspede sem nome ===
OK, recusado: O nome do hóspede não pode ficar vazio.

=== Teste 8: reserva com 0 diárias ===
OK, recusado: A reserva precisa ter de 1 a 30 diárias.

=== Teste 9: reserva com 31 diárias ===
OK, recusado: A reserva precisa ter de 1 a 30 diárias.

=== Teste 10: reserva com data inexistente (31/02) ===
OK, recusado: A data de entrada é inválida. Use o formato AAAA-MM-DD.

=== Teste 11: primeiro hóspede menor de idade ===
OK, recusado: O primeiro hóspede é o responsável pela reserva e precisa ser maior de idade (Lucas tem 15 anos).

=== Teste 12: capacidade do quarto simples (1 pessoa) ===
OK, aceito: Carlos Alves no quarto simples
OK, recusado: O quarto 101 (Simples) comporta no máximo 1 hóspede(s).

=== Teste 13: o mesmo CPF duas vezes na reserva ===
OK, recusado: O CPF de Maria S. já está nesta reserva.
OK, aceito: João Souza. A reserva tem 2 hóspedes

=== Teste 14: cálculo do total (composição) ===
Reserva 2: (210,00 + 50,00) x 3 = esperado 780,00, calculado 780,00
Reserva 3: café por dia com uma criança de 4 anos = esperado 50,00, calculado 50,00
Reserva 3: (418,00 + 50,00) x 2 = esperado 936,00, calculado 936,00

=== Teste 15: pousada com dois quartos de mesmo número ===
OK, recusado: Já existe um quarto com o número 202.

=== Teste 16: reserva sem nenhum hóspede ===
OK, recusado: A reserva precisa ter pelo menos um hóspede.

=== Teste 17: duas reservas do mesmo quarto no mesmo período ===
OK, aceita: reserva #2 no quarto 202 de 20/11 a 23/11
OK, recusado: O quarto 202 já está reservado de 20/11/2026 a 23/11/2026 (reserva #2).

=== Teste 18: entrada no mesmo dia da saída da outra reserva ===
OK, aceita: reserva #4 no quarto 202 a partir de 23/11
Faturamento previsto da pousada: R$ 2.476,00
Próximo código de reserva: 5

=== Teste 19: paraArray() e json_encode (o que a rota JSON mostra) ===
{
    "codigo": 1,
    "quarto": {
        "numero": 101,
        "tipo": "Simples",
        "capacidade": 1,
        "diariaBase": 120,
        "diaria": 120,
        "descricao": "Quarto simples 101: uma cama de solteiro, ideal para quem viaja sozinho"
    },
    "dataEntrada": "2026-11-10",
    "dataSaida": "2026-11-12",
    "diarias": 2,
    "hospedes": [
        {
            "nome": "Carlos Alves",
            "cpf": "67890123456",
            "idade": 28
        }
    ],
    "cafeDiario": 25,
    "total": 290
}

=== Teste 20: bônus, salvar e carregar as reservas em JSON ===
OK, salvas 4 reservas no arquivo
OK, carregadas 4 reservas; faturamento R$ 2.476,00

Fim dos testes.
```

**Explicação de cada linha:**

| Teste | Regra ou conceito testado | O que a saída comprova |
|---|---|---|
| 1 | Herança e `parent::__construct` | As três filhas de `Quarto` são criadas e cada uma recebe a sua capacidade fixa (1, 2 e 3) pelo construtor da mãe. |
| 2 | Polimorfismo (OO3) | O mesmo `foreach` chama `descrever()` e `calcularDiaria()` em três classes diferentes. O simples usa a diária base (120), o duplo soma a vista (180 + 30 = 210) e a suíte soma a hidromassagem e 10% de taxa ((300 + 80) x 1,10 = 418). |
| 3 | Diária precisa ser maior que zero (`Quarto::__construct`) | O quarto com diária 0 é recusado com exceção. |
| 4 | Encapsulamento do CPF (`Hospede`) | O CPF digitado com pontos e traço é guardado só com os dígitos e exibido mascarado. |
| 5 | CPF precisa ter 11 dígitos | Um CPF de 9 dígitos é recusado. |
| 6 | Idade entre 0 e 120 anos | A idade -3 é recusada. |
| 7 | Nome não pode ficar vazio | Um nome feito só de espaços é recusado (o `trim` tira os espaços antes de validar). |
| 8 e 9 | Reserva tem de 1 a 30 diárias (`Reserva::__construct`) | 0 e 31 diárias são recusadas: os dois limites da regra funcionam. |
| 10 | Data de entrada precisa existir | 31/02 é recusado. Sem a conferência do `format`, o PHP transformaria essa data em 03/03 sem avisar. |
| 11 | Primeiro hóspede (responsável) precisa ser maior de idade (`Reserva::adicionarHospede`) | Um adolescente de 15 anos não pode abrir a reserva. |
| 12 | Capacidade do quarto (`Reserva::adicionarHospede`) | O primeiro hóspede entra no quarto simples; o segundo é recusado porque o quarto comporta 1 pessoa. |
| 13 | CPF repetido na mesma reserva (`Reserva::adicionarHospede`) | A mesma pessoa (mesmo CPF, mesmo que com outro nome) não entra duas vezes; um hóspede diferente é aceito em seguida. |
| 14 | Composição: cálculo sobre a lista (OO6) | `calcularTotal()` bate com a conta feita à mão nas duas reservas. Na suíte, a criança de 4 anos não paga café, então o café do dia é 50 e não 75. |
| 15 | Número de quarto único (`Pousada::adicionarQuarto`) | Um segundo quarto 202 é recusado. |
| 16 | Reserva precisa de hóspede (`Pousada::adicionarReserva`) | Uma reserva sem ninguém é recusada. |
| 17 | Conflito de datas (`Pousada::adicionarReserva` + `Reserva::conflitaCom`) | Com o quarto 202 ocupado de 20/11 a 23/11, uma reserva que começa em 22/11 é recusada. |
| 18 | Limite do conflito de datas | Uma reserva que começa no dia da saída da anterior (23/11) é aceita, porque um hóspede sai e o outro entra no mesmo dia. O faturamento (780 + 470 + 290 + 936 = 2.476) e o próximo código (5) estão corretos. |
| 19 | `paraArray()` e `json_encode` (OO7, W2) | A reserva vira um array com o quarto e a lista de hóspedes dentro, que é o mesmo formato da rota JSON. |
| 20 | Bônus: persistência | As 4 reservas são salvas em um arquivo e carregadas em uma pousada nova, com o mesmo faturamento: os objetos foram recriados corretamente a partir do JSON. |

## Camada web

Servidor iniciado com `php -S localhost:8000 -t public -d display_errors=1 -d output_buffering=0`.
As saídas abaixo foram geradas com `curl -i` no Linux; no Windows, o comando é `curl.exe -i`.

**Uma página que existe:** `curl -i "http://localhost:8000/?pagina=quartos"`

```text
HTTP/1.1 200 OK
Host: localhost:8000
Date: Wed, 04 Nov 2026 16:03:39 GMT
Connection: close
X-Powered-By: PHP/8.4.27
Content-type: text/html; charset=UTF-8

<!DOCTYPE html>
<html lang="pt-BR">
```

O status é `200 OK` e o conteúdo é HTML.

**Uma página que não existe:** `curl -i "http://localhost:8000/?pagina=inexistente"`

```text
HTTP/1.1 404 Not Found
Host: localhost:8000
Date: Wed, 04 Nov 2026 16:03:39 GMT
Connection: close
X-Powered-By: PHP/8.4.27
Content-type: text/html; charset=UTF-8

<!DOCTYPE html>
<html lang="pt-BR">
```

O status é `404 Not Found`, e a página mostra a mensagem de erro com o mesmo cabeçalho e menu. Uma reserva inexistente (`?pagina=reserva&codigo=999`) também devolve 404.

**A rota JSON:** `curl -i "http://localhost:8000/?formato=json"` (trecho: o primeiro quarto, a primeira reserva e o faturamento)

```text
HTTP/1.1 200 OK
Host: localhost:8000
Date: Wed, 04 Nov 2026 16:03:39 GMT
Connection: close
X-Powered-By: PHP/8.4.27
Content-Type: application/json; charset=utf-8

{
    "nome": "Pousada Serra Verde",
    "cidade": "Boa Viagem - CE",
    "quartos": [
        {
            "numero": 101,
            "tipo": "Simples",
            "capacidade": 1,
            "diariaBase": 120,
            "diaria": 120,
            "descricao": "Quarto simples 101: uma cama de solteiro, ideal para quem viaja sozinho"
        },
        ...
    ],
    "reservas": [
        {
            "codigo": 1,
            "quarto": {
                "numero": 202,
                "tipo": "Duplo",
                "capacidade": 2,
                "diariaBase": 180,
                "diaria": 210,
                "descricao": "Quarto duplo 202: cama de casal, com vista para a serra",
                "vistaParaSerra": true
            },
            "dataEntrada": "2026-11-20",
            "dataSaida": "2026-11-23",
            "diarias": 3,
            "hospedes": [
                {
                    "nome": "Nagilla Maria",
                    "cpf": "12345678901",
                    "idade": 34
                },
                {
                    "nome": "Davi Maciel",
                    "cpf": "23456789012",
                    "idade": 36
                }
            ],
            "cafeDiario": 50,
            "total": 780
        },
        ...
    ],
    "faturamento": 2942
}
```

O cabeçalho `Content-Type: application/json; charset=utf-8` está presente, e o corpo é o `paraArray()` da pousada passado pelo `json_encode`.

**O formulário com um dado inválido:** duas pessoas no quarto simples 101.

`curl -i -X POST "http://localhost:8000/?pagina=nova-reserva" -d "quarto=101&entrada=2026-11-25&diarias=2&nome[]=Ana&cpf[]=11122233344&idade[]=30&nome[]=Beto&cpf[]=22233344455&idade[]=31"`

```text
HTTP/1.1 400 Bad Request
Host: localhost:8000
Date: Wed, 04 Nov 2026 16:03:39 GMT
Connection: close
X-Powered-By: PHP/8.4.27
Content-type: text/html; charset=UTF-8

...
<p class="alerta alerta-erro"><strong>Reserva recusada:</strong> O quarto 101 (Simples) comporta no máximo 1 hóspede(s).</p>
```

Log do servidor:

```text
[Wed Nov  4 13:03:38 2026] PHP 8.4.27 Development Server (http://localhost:8000) started
[Wed Nov  4 13:03:39 2026] [::1]:54816 Accepted
[Wed Nov  4 13:03:39 2026] [::1]:54816 [200]: GET /?pagina=quartos
[Wed Nov  4 13:03:39 2026] [::1]:54816 Closing
[Wed Nov  4 13:03:39 2026] [::1]:54830 Accepted
[Wed Nov  4 13:03:39 2026] [::1]:54830 [404]: GET /?pagina=inexistente
[Wed Nov  4 13:03:39 2026] [::1]:54830 Closing
[Wed Nov  4 13:03:39 2026] [::1]:54842 Accepted
[Wed Nov  4 13:03:39 2026] [::1]:54842 [200]: GET /?formato=json
[Wed Nov  4 13:03:39 2026] [::1]:54842 Closing
[Wed Nov  4 13:03:39 2026] [::1]:54858 Accepted
[Wed Nov  4 13:03:39 2026] [::1]:54858 [400]: POST /?pagina=nova-reserva
[Wed Nov  4 13:03:39 2026] [::1]:54858 Closing
```

A exceção lançada em `Reserva::adicionarHospede()` é capturada pelo `try/catch` do `index.php`. A página responde `400 Bad Request` e mostra a mensagem da exceção acima do formulário, que volta preenchido com o que foi digitado. Quando os dados são válidos, a resposta é `303 See Other`, que redireciona para `?pagina=reserva&codigo=N&criada=1`, e a reserva fica salva em `dados/reservas.json`.

_(Acrescente aqui o print da página com a mensagem de recusa, tirado no navegador.)_
