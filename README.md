# ISP - Interface Segregation Principle

Projeto de estudo que aplica o **Princípio da Segregação de Interfaces**, a letra **I** do SOLID.

## O que diz o princípio

O ISP foi formulado por Robert C. Martin:

> Nenhum cliente deve ser forçado a depender de métodos que não utiliza.

Aqui, **cliente** é qualquer código que usa a interface. Na prática, é melhor ter várias interfaces pequenas e específicas do que uma única interface grande e genérica.

## O problema

```php
interface Multifuncional
{
    public function imprimir(string $documento): void;
    public function digitalizar(string $documento): void;
    public function enviarFax(string $documento): void;
}

class ImpressoraSimples implements Multifuncional
{
    public function imprimir(string $documento): void
    {
        echo "Imprimindo '{$documento}'" . PHP_EOL;
    }

    public function digitalizar(string $documento): void
    {
        throw new LogicException('Esta impressora não digitaliza.');
    }

    public function enviarFax(string $documento): void
    {
        throw new LogicException('Esta impressora não envia fax.');
    }
}
```

`ImpressoraSimples` só imprime, mas é obrigada a implementar os outros métodos. Por isso:

- a classe promete algo que não cumpre, e o erro só aparece em tempo de execução;
- mudar a assinatura de `enviarFax` obriga a alterar até quem não usa fax;
- quem recebe uma `Multifuncional` não sabe quais métodos pode chamar com segurança.

## A solução

Cada capacidade ganha a sua própria interface:

```php
interface Impressora
{
    public function imprimir(string $documento): void;
}

interface Digitalizadora
{
    public function digitalizar(string $documento): void;
}

interface Fax
{
    public function enviarFax(string $documento): void;
}
```

Cada classe implementa somente o que sabe fazer:

```php
class ImpressoraSimples implements Impressora
{
    public function imprimir(string $documento): void
    {
        echo "Imprimindo '{$documento}'" . PHP_EOL;
    }
}

class ImpressoraMultifuncional implements Impressora, Digitalizadora, Fax
{
    public function imprimir(string $documento): void
    {
        echo "Imprimindo '{$documento}'" . PHP_EOL;
    }

    public function digitalizar(string $documento): void
    {
        echo "Digitalizando '{$documento}'" . PHP_EOL;
    }

    public function enviarFax(string $documento): void
    {
        echo "Enviando '{$documento}' por fax" . PHP_EOL;
    }
}
```

O cliente pede apenas o que precisa:

```php
class RelatorioService
{
    public function __construct(private Impressora $impressora)
    {
    }

    public function emitir(string $relatorio): void
    {
        $this->impressora->imprimir($relatorio);
    }
}

(new RelatorioService(new ImpressoraSimples()))->emitir('Vendas');
(new RelatorioService(new ImpressoraMultifuncional()))->emitir('Estoque');
```

`RelatorioService` funciona com as duas impressoras e não conhece digitalização nem fax.

## Sinais de violação

- Métodos vazios ou que só lançam exceção de "não suportado".
- Classes que implementam uma interface e usam apenas parte dela.
- Mudanças na interface que afetam classes sem relação com a mudança.

## Relação com outros princípios

- **SRP:** trata das responsabilidades de uma classe. O ISP trata do que a interface exige de quem a usa ou implementa.
- **LSP:** um método que lança "não suportado" também costuma violar o LSP, pois a classe não substitui o tipo que declara.
- **DIP:** recomenda depender de abstrações. O ISP ajuda a manter essas abstrações pequenas.

## Benefícios

- Menor acoplamento entre as classes.
- Contratos claros, que a classe cumpre por inteiro.
- Testes mais simples, com menos métodos para simular.

## Quando não exagerar

Segregar não significa criar uma interface para cada método. Se os métodos são sempre usados juntos, eles podem ficar na mesma interface. O critério é o uso pelos clientes, não a quantidade de métodos.
