# Pousada Serra Verde

> Trabalho individual de Programação Web I (IFCE Campus Boa Viagem): sistema web orientado a objetos em PHP.

**Autor:** Davi Maciel
**Tema:** 09 - Pousada
**Vídeo:** _(cole aqui o link do vídeo)_

## O problema

Pousadas pequenas do interior, como as de Boa Viagem, costumam controlar as reservas em um caderno. Com isso, acontece de o mesmo quarto ser reservado duas vezes para a mesma data, de entrar mais gente do que o quarto comporta ou de o valor da estadia ser calculado errado. Este sistema serve à recepção da pousada: ele mostra os quartos e os seus preços, lista as reservas e cadastra uma nova reserva com os seus hóspedes, recusando os dados que quebram as regras da casa.

## Como executar

Requisitos: PHP 8.3 ou superior (no Debian/Ubuntu: `sudo apt install php-cli`).

```
git clone https://github.com/SEU-USUARIO/pweb1-trabalho-oo.git
cd pweb1-trabalho-oo
php -S localhost:8000 -t public -d display_errors=1 -d output_buffering=0
```

Abra http://localhost:8000

Para rodar o roteiro de testes no terminal:

```
php teste.php
```

As reservas criadas pelo formulário ficam salvas em `dados/reservas.json` (bônus de persistência). Para voltar às reservas de exemplo, apague esse arquivo.

## Telas

_(Coloque 2 ou 3 prints na pasta `docs/` e mostre aqui.)_

## Rotas

| URL | O que mostra | Método | Status |
|---|---|---|---|
| `/` ou `/?pagina=inicio` | Resumo da pousada: total de quartos, reservas, faturamento previsto e regras da casa | GET | 200 |
| `/?pagina=quartos` | Os quartos, cada um com a sua descrição e diária (foreach polimórfico) | GET | 200 |
| `/?pagina=reservas` | Tabela com todas as reservas | GET | 200 |
| `/?pagina=reserva&codigo=1` | Detalhe de uma reserva e os seus hóspedes | GET | 200 |
| `/?pagina=reserva&codigo=999` | Reserva inexistente | GET | 404 |
| `/?pagina=inexistente` | Página inexistente | GET | 404 |
| `/?formato=json` | A pousada inteira (quartos e reservas) em JSON | GET | 200 |
| `/?pagina=nova-reserva` | Formulário de nova reserva | GET | 200 |
| `/?pagina=nova-reserva` (formulário) | Cria a reserva e redireciona para o detalhe dela | POST | 303 |
| `/?pagina=nova-reserva` (formulário com dado inválido) | O formulário de novo, com a mensagem da exceção | POST | 400 |

## Regras de negócio

| Nº | Regra | Classe e método | Mensagem da exceção |
|---|---|---|---|
| 1 | O quarto comporta no máximo a sua capacidade (simples 1, duplo 2, suíte 3) | `Reserva::adicionarHospede()` | O quarto 101 (Simples) comporta no máximo 1 hóspede(s). |
| 2 | O primeiro hóspede é o responsável e precisa ser maior de idade | `Reserva::adicionarHospede()` | O primeiro hóspede é o responsável pela reserva e precisa ser maior de idade (Lucas tem 15 anos). |
| 3 | A mesma pessoa (CPF) não entra duas vezes na reserva | `Reserva::adicionarHospede()` | O CPF de Maria S. já está nesta reserva. |
| 4 | O mesmo quarto não pode ter duas reservas em períodos que se cruzam | `Pousada::adicionarReserva()` | O quarto 202 já está reservado de 20/11/2026 a 23/11/2026 (reserva #2). |
| 5 | Uma reserva tem de 1 a 30 diárias | `Reserva::__construct()` | A reserva precisa ter de 1 a 30 diárias. |
| 6 | A reserva precisa de pelo menos um hóspede | `Pousada::adicionarReserva()` | A reserva precisa ter pelo menos um hóspede. |
| 7 | O CPF precisa ter 11 dígitos | `Hospede::__construct()` | O CPF de José precisa ter 11 dígitos. |
| 8 | A idade fica entre 0 e 120 anos | `Hospede::__construct()` | A idade de José precisa estar entre 0 e 120 anos. |
| 9 | A data de entrada precisa existir no calendário | `Reserva::__construct()` | A data de entrada é inválida. Use o formato AAAA-MM-DD. |
| 10 | A diária de um quarto precisa ser maior que zero | `Quarto::__construct()` | A diária do quarto 102 precisa ser maior que zero. |
| 11 | Não existem dois quartos com o mesmo número | `Pousada::adicionarQuarto()` | Já existe um quarto com o número 202. |

### Como o valor é calculado

| Quarto | Diária |
|---|---|
| Simples | diária base |
| Duplo | diária base + R$ 30,00 se tiver vista para a serra |
| Suíte | (diária base + R$ 80,00 se tiver hidromassagem) + 10% de taxa de serviço |

Total da reserva = (diária do quarto + café da manhã de todos os hóspedes) x número de diárias. O café custa R$ 25,00 por hóspede por dia, e crianças de até 5 anos não pagam.

## Onde está cada requisito

| Requisito | Onde |
|---|---|
| OO1. 5+ classes com construtor, atributos tipados e `strict_types` | `src/` (8 classes) |
| OO2. Hierarquia com `extends`, `parent::__construct` e sobrescrita | `Quarto` → `QuartoSimples`, `QuartoDuplo`, `Suite` |
| OO3. Polimorfismo | `foreach` da página de quartos (`public/index.php`) e teste 2 do `teste.php` |
| OO4. Encapsulamento | nenhum atributo `public`; só getters; validação nos construtores |
| OO5. Regras com `throw` e `try/catch` | tabela acima; `try/catch` no `index.php` e no `teste.php` |
| OO6. Composição | `Reserva` tem `Hospede`s: `adicionarHospede()` e `calcularTotal()` |
| OO7. `paraArray()` | `Quarto` (e filhas), `Hospede`, `Reserva`, `Pousada` |
| OO8. Uma classe por arquivo, com `require_once` | `src/*.php` |
| W1. Páginas por `?pagina=` e 404 | `public/index.php`, parte 5 |
| W2. Rota JSON | `public/index.php`, parte 4 |
| W3. Formulário POST com a mensagem da exceção | `public/index.php`, parte 3, e a página `nova-reserva` |
| W4. `htmlspecialchars` | função `e()` no topo do `index.php`, usada em todo dado exibido |
| W5. Lógica no topo, HTML depois | `public/index.php` |
| Bônus. Persistência em JSON | `src/RepositorioReservas.php` |

## Documentação

- [Modelagem (diagrama de classes)](docs/modelagem.md)
- [Testes](docs/testes.md)
- [Diário de uso de LLM](docs/llm.md)
- [Relatório (PDF)](docs/relatorio.pdf)

## Ferramentas utilizadas

| Ferramenta | Para que usei |
|---|---|
| PHP 8.3 | Linguagem do sistema e servidor embutido (`php -S`) para rodar o site |
| VS Code | Editor do código e da documentação |
| Git e GitHub | Versionamento, issues, branches, pull requests e tags dos marcos |
| curl | Conferir os cabeçalhos e o status das rotas (`curl -i`) |
| Navegador e DevTools | Testar as páginas e o formulário, ver o status e o redirecionamento na aba Rede |
| LLM: Claude (Claude Code) | Apoio na modelagem, no código e na documentação (ver o [diário](docs/llm.md)) |
| Gravador de tela: _(qual?)_ | Gravar o vídeo de apresentação |
