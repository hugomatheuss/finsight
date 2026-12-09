# TASK-005 · Conciliação e visão mensal

## Escopo autorizado

Implementar conciliação básica e controle mensal para o cenário sintético aprovado. O usuário registra um extrato revisado em uma conta corrente, consulta os valores do mês e confirma o vínculo entre uma obrigação e um débito. [TASK-001](TASK-001.md) · [Roadmap](../ROADMAP.md)

| Rastreabilidade | Entrega |
| --- | --- |
| `AC-003`, `AC-004`, `RP-007`, `RF-009`, `RF-010` | Seleção explícita de um débito efetivado com o mesmo valor e no mês do vencimento. A descrição ajuda a identificar candidatos. Se houver dois débitos compatíveis, a obrigação permanece em aberto até a confirmação. |
| `AC-005`, `RN-011`, `RN-027`, `Q-009` | Identidade da movimentação por conta, situação e referência no layout sintético. Linhas com a mesma referência, data e valor podem compartilhar a movimentação e conservam cada fonte. Divergências de data ou valor e referências ausentes permanecem em revisão no documento. |
| `AC-006`, `RF-008`, `RN-014`, `RN-015`, `RN-024`, `RN-025` | Visões de competência, vencimentos e caixa da conta selecionada. Os cálculos usam centavos inteiros e a cobertura indica intervalos documentados no mês. |
| `AC-007`, `RN-006`, `RN-028`, `RN-030` | Débitos previstos são exibidos separadamente das saídas efetivadas. Campos desconhecidos permanecem visíveis e os totais de caixa têm indicação de ausência de dados. |
| `SEC-001`, `RN-022` | Autorização por usuário para conta, extrato e obrigação. A conciliação tem unicidade por débito e por obrigação. A edição financeira de uma obrigação conciliada exige uma estratégia futura de revisão da baixa. |

## Decisões do recorte

O cadastro desta etapa cobre o nome de uma conta corrente e débitos em BRL extraídos pelo layout sintético. O pagamento confirmado associa o débito à obrigação. O total de caixa considera os débitos efetivados e permanece igual após o vínculo. A cobertura é a união dos intervalos dos extratos registrados na conta, recortada para o mês consultado. [Regras financeiras](../../domain/FINANCIAL_RULES.md) · [Regras de conciliação](../../domain/RECONCILIATION_RULES.md)

A regra de mês do vencimento e a identidade da movimentação aplicam-se ao ensaio. Janelas por tipo, tolerâncias, reversão de vínculo, pagamentos parciais e referências de layouts reais continuam em aberto. [Questões abertas](../../discovery/OPEN_QUESTIONS.md)

## Conferir no ambiente local

Com PostgreSQL e o runtime já instalados, execute:

```bash
docker compose -f compose.yaml -f compose.runtime.yaml run --rm runtime sh -ec '
  php artisan migrate
  npm run build
  php artisan test
'
```

Na aplicação, cadastre uma obrigação **Condomínio Exemplo** com competência **abril de 2026**. Vincule e confirme o boleto sintético. Revise o extrato sintético e registre-o em uma conta corrente. Na **Visão mensal**, selecione **maio de 2026** e confira cobertura até 15 de maio, saída observada de R$ 380,00 e o débito candidato `MOV-A`. Após confirmar a baixa, a obrigação fica liquidada. O caixa de maio mantém R$ 380,00 e a competência de abril mantém a cobrança de R$ 380,00. [Amostras sintéticas e worker](TASK-004.md#executar-no-ambiente-local)

## Estado da execução

O responsável confirmou o sucesso da execução das migrations, do build e da suíte integrada no Docker. Nesta sessão foram conferidos a sintaxe PHP, a formatação com Pint, os tipos Vue e cinco cenários de cobertura. [Status do projeto](../PROJECT_STATUS.md)

## OUT_OF_SCOPE · Ampliações

Pagamentos parciais, desfazer baixa, transferências, cartões, outras moedas, movimentações com layouts reais, indicadores de renda e recomendações.
