# Modelagem

## Diagrama de classes

Legenda: `<|--` herança ("é um"), `*--` composição ("tem um"), `-->` associação ("usa"), `#` protected, `-` private, `+` public. Itálico (`*`) marca o que é abstrato.

```mermaid
classDiagram
    Quarto <|-- QuartoSimples
    Quarto <|-- QuartoDuplo
    Quarto <|-- Suite
    Pousada "1" *-- "*" Quarto
    Pousada "1" *-- "*" Reserva
    Reserva "1" *-- "1..*" Hospede
    Reserva --> Quarto
    RepositorioReservas ..> Pousada : salva e carrega

    class Quarto {
        <<abstract>>
        #int numero
        #float diariaBase
        #int capacidade
        +__construct(int numero, float diariaBase, int capacidade)
        +getNumero() int
        +getDiariaBase() float
        +getCapacidade() int
        +getTipo()* string
        +calcularDiaria() float
        +descrever() string
        +paraArray() array
    }
    class QuartoSimples {
        +__construct(int numero, float diariaBase)
        +getTipo() string
        +descrever() string
    }
    class QuartoDuplo {
        -bool vistaParaSerra
        +__construct(int numero, float diariaBase, bool vistaParaSerra)
        +temVistaParaSerra() bool
        +getTipo() string
        +calcularDiaria() float
        +descrever() string
        +paraArray() array
    }
    class Suite {
        -bool hidromassagem
        +__construct(int numero, float diariaBase, bool hidromassagem)
        +temHidromassagem() bool
        +getTipo() string
        +calcularDiaria() float
        +descrever() string
        +paraArray() array
    }
    class Hospede {
        -string nome
        -string cpf
        -int idade
        +__construct(string nome, string cpf, int idade)
        +getNome() string
        +getCpf() string
        +getCpfMascarado() string
        +getIdade() int
        +ehMaiorDeIdade() bool
        +paraArray() array
    }
    class Reserva {
        -int codigo
        -Quarto quarto
        -DateTimeImmutable dataEntrada
        -int diarias
        -array hospedes
        +__construct(int codigo, Quarto quarto, string dataEntrada, int diarias)
        +adicionarHospede(Hospede hospede) void
        +calcularCafeDiario() float
        +calcularTotal() float
        +conflitaCom(Reserva outra) bool
        +getDataSaida() DateTimeImmutable
        +contarHospedes() int
        +paraArray() array
    }
    class Pousada {
        -string nome
        -string cidade
        -array quartos
        -array reservas
        +__construct(string nome, string cidade)
        +adicionarQuarto(Quarto quarto) void
        +adicionarReserva(Reserva reserva) void
        +buscarQuarto(int numero) Quarto
        +buscarReserva(int codigo) Reserva
        +proximoCodigo() int
        +calcularFaturamento() float
        +paraArray() array
    }
    class RepositorioReservas {
        -string arquivo
        +__construct(string arquivo)
        +existe() bool
        +salvar(Pousada pousada) void
        +carregar(Pousada pousada) void
    }
```

## Justificativas

### Herança

A classe mãe é **`Quarto`** e as filhas são **`QuartoSimples`**, **`QuartoDuplo`** e **`Suite`**. A frase "X é um quarto" vale para as três: um quarto simples é um quarto, um quarto duplo é um quarto, uma suíte é um quarto. Todas têm número, diária base e capacidade, e por isso esses atributos ficam na mãe, como `protected`, para que as filhas possam usá-los nos cálculos.

Cada filha chama `parent::__construct(...)` passando a sua capacidade fixa (1, 2 ou 3 pessoas). Assim, quem cria um quarto simples não precisa (nem consegue) informar uma capacidade errada.

Métodos sobrescritos:

| Método | Quem sobrescreve | Por quê |
|---|---|---|
| `calcularDiaria()` | `QuartoDuplo`, `Suite` | O duplo soma R$ 30,00 quando tem vista para a serra. A suíte soma R$ 80,00 da hidromassagem e cobra 10% de taxa de serviço. O simples usa o cálculo da mãe (a diária base). |
| `descrever()` | as três filhas | Cada tipo de quarto se apresenta com o seu texto. |
| `paraArray()` | `QuartoDuplo`, `Suite` | Chamam `parent::paraArray()` e acrescentam o atributo próprio (`vistaParaSerra` ou `hidromassagem`). |

`Quarto` é **abstrata** porque, na pousada, não existe um "quarto genérico": todo quarto é de um dos três tipos. Ser abstrata impede o `new Quarto(...)`. O método `getTipo()` também é abstrato, porque só a filha sabe o próprio tipo; com isso, toda nova filha é obrigada a implementá-lo.

O polimorfismo aparece na página de quartos (`public/index.php`) e no teste 2 (`teste.php`): um `foreach` percorre quartos de classes diferentes e chama `descrever()` e `calcularDiaria()`; cada objeto responde do seu jeito.

### Composição

- **`Reserva` tem `Hospede`s** (relação principal do tema). Uma reserva não é um hóspede: ela guarda uma lista de hóspedes (`private array $hospedes`). O método `adicionarHospede()` coloca um hóspede na lista, mas antes aplica as regras (capacidade, responsável maior de idade, CPF repetido). Os métodos `calcularCafeDiario()` e `calcularTotal()` calculam sobre a lista: percorrem os hóspedes e cobram R$ 25,00 de café por pessoa por dia, exceto crianças de até 5 anos.
- **`Pousada` tem `Quarto`s e `Reserva`s.** A pousada não é um quarto nem uma reserva; ela guarda as duas listas. `adicionarReserva()` impede reservas sem hóspede e reservas do mesmo quarto em períodos que se cruzam. `calcularFaturamento()` soma o total de todas as reservas.
- **`Reserva` usa um `Quarto`** (associação): cada reserva aponta para o quarto reservado e pede a ele a capacidade e a diária. O quarto existe antes e depois da reserva, por isso a seta é de associação, e não de composição.

### Encapsulamento

Nenhum atributo é `public`. Os atributos de `Quarto` são `protected` (as filhas precisam deles); todos os outros são `private`.

- **Getters:** todos os dados que as páginas e o JSON precisam mostrar têm getter (`getNumero()`, `getNome()`, `getDataSaida()`, etc.). `getHospedes()` devolve uma cópia do array, então quem chama não consegue colocar um hóspede na lista sem passar por `adicionarHospede()`.
- **Setters:** nenhuma classe tem setter. Todas as validações ficam no construtor e nos métodos `adicionar...()`. Um hóspede não muda de CPF depois de cadastrado, e trocar o quarto ou as datas de uma reserva já confirmada poderia criar um conflito que a pousada não conferiu. Se a pousada quiser permitir isso no futuro, o certo é criar um método como `alterarDatas()` que valide de novo, e não um setter simples.
- **Validação:** `Hospede` guarda o CPF só com os dígitos e mostra na tela apenas a versão mascarada (`getCpfMascarado()`).

### Persistência (bônus)

`RepositorioReservas` não faz parte do domínio da pousada: a única tarefa dela é ler e gravar o arquivo `dados/reservas.json`. Ela salva o `paraArray()` de cada reserva com `json_encode` e `file_put_contents`. Ao carregar, usa `json_decode` e recria os objetos com `new Reserva(...)`, `adicionarHospede(...)` e `adicionarReserva(...)`, de modo que as regras de negócio também valem para os dados lidos do arquivo. O arquivo fica fora da pasta `public/` para que ninguém consiga baixá-lo pelo navegador.
