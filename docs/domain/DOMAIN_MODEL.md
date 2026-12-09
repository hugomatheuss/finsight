# Modelo conceitual do domínio

## PROPOSED · Conceitos candidatos

Os nomes abaixo orientam a descoberta. O diagrama mostra relações semânticas candidatas. Limites dos conceitos e relações finais estão sujeitos à validação do domínio. [Glossário](GLOSSARY.md) · [Questões abertas](../discovery/OPEN_QUESTIONS.md)

| Conceito | Responsabilidade conceitual | Exemplo ou limite |
| --- | --- | --- |
| `User` | Pessoa que gerencia seus dados financeiros, preferências e revisões. | Titular do espaço financeiro pessoal. |
| `FinancialAccount` | Meio ou posição em que o usuário acompanha movimentações e saldos. | Conta corrente, poupança, carteira, dinheiro em espécie ou cartão de crédito. O limite do cartão é uma informação distinta do saldo. |
| `FinancialDocument` | Material de origem que contém informações financeiras e pode ser vinculado como evidência. | Um comprovante sustenta um pagamento. Um extrato pode conter muitos eventos e posições. |
| `DocumentProcessing` | Execução de interpretação ou reprocessamento de um documento. | Estado da execução, resultado, falhas e versões relevantes para rastreabilidade. |
| `ExtractedRecord` | Observação estruturada com referência à origem e indicação de lacunas ou incertezas. | Linha de extrato, componente de tarifa ou data candidata. Sua consolidação depende de validação. |
| `FinancialTransaction` | Movimentação financeira observada em uma conta ou cartão. | Compra, crédito, débito, transferência ou estorno. O agendamento de um débito é uma previsão. |
| `FinancialCommitment` | Registro que organiza um compromisso de despesa ou receita, recorrente, parcelado ou pontual. | Aluguel, internet ou receita eventual, cadastráveis com informações parciais. |
| `FinancialContract` | Informação sobre o acordo formal e as condições que sustentam um compromisso. | Prazo, condições de financiamento, encargos e suas alterações quando conhecidos. |
| `FinancialObligation` | Valor devido em uma ocorrência do compromisso, na direção a pagar ou a receber, com referência temporal. | Prestação ou cobrança do mês. Pode estar em aberto, prevista ou liquidada conforme a evidência. |
| `Payment` | Evento de liquidação financeira, com possível vínculo a uma obrigação e a uma movimentação observada. | Pagamento de boleto, evidenciado por comprovante e extrato. Baixas parciais seguem em descoberta. |
| `Category` | Natureza financeira do registro, com possibilidade de subcategoria. | Moradia e condomínio podem representar níveis distintos. |
| `Tag` | Agrupamento personalizado independente da natureza financeira. | Etiquetas para uma reforma ou viagem reúnem gastos de diversas categorias. |
| `Recurrence` | Padrão temporal de ocorrência associado a um compromisso. | Cobrança mensal com valor variável. |
| `Installment` | Parte de um valor distribuído em um plano de parcelas. | Próxima parcela de uma compra ou financiamento, com posição e vencimento quando conhecidos. |
| `Reconciliation` | Associação entre evidências, movimentos ou registros que se referem a um mesmo evento ou relação financeira. | Vincular comprovante e débito, emparelhar transferências próprias ou relacionar estorno à compra. |
| `FinancialPeriod` | Intervalo usado para análise, com cobertura e base temporal explícitas. | Mês de referência com extrato disponível apenas até parte do período. |
| `FinancialSnapshot` | Posição financeira em uma data de referência. | Saldo devedor, saldo em conta ou limite de crédito registrado em uma data. |
| `FinancialInsight` | Interpretação explicável de indicadores, com contexto e limitações. | Sugestão que considera cobertura dos dados e importância declarada da despesa. |
| `FinancialGoal` | Resultado financeiro que o usuário pretende alcançar. | Formar uma reserva até uma data desejada. |
| `Budget` | Alocação planejada para um período e um agrupamento de gastos. | Limite planejado para uma categoria ou etiqueta em um mês. |

```mermaid
flowchart LR
    Document["FinancialDocument"] -->|origina execução| Processing["DocumentProcessing"]
    Processing -->|produz| Extracted["ExtractedRecord"]
    Document -->|pode evidenciar| Payment["Payment"]
    Extracted -->|pode informar| Transaction["FinancialTransaction"]
    Extracted -->|pode informar| Obligation["FinancialObligation"]
    Extracted -->|pode atualizar posição| Snapshot["FinancialSnapshot"]
    Contract["FinancialContract"] -->|pode sustentar| Commitment["FinancialCommitment"]
    Commitment -->|origina ocorrências| Obligation
    Payment -->|pode liquidar| Obligation
    Reconciliation["Reconciliation"] -->|associa evidência| Payment
    Reconciliation -->|associa movimento| Transaction
    Account["FinancialAccount"] -->|contextualiza| Transaction
```

Em uma assinatura cadastrada manualmente, o compromisso organiza a relação recorrente, a cobrança de um mês representa a obrigação, e seu débito observado é a transação. O pagamento descreve a liquidação associada à cobrança. Um comprovante, se disponível, é o documento que serve de evidência. A conta acompanha o débito. Um contrato formal registra as condições quando conhecido.

## OPEN · Limites do modelo

Aprofundar vencimentos e valores desconhecidos, baixa parcial, antecipação, renegociação, recorrência variável, visão de caixa e competência, e representação de cartões. Validar com os casos exploratórios antes de decidir a estrutura do domínio. [Q-004 a Q-009 e Q-016](../discovery/OPEN_QUESTIONS.md)
