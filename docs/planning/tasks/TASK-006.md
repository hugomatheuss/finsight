# TASK-006 · Recomendações contextualizadas na visão mensal

## Escopo

Explicar pendências, cobertura e despesas classificadas a partir dos indicadores do mês. Registrar a importância das despesas por decisão do usuário e ligar cada sugestão aos registros que a sustentam. Este primeiro fluxo usa regras locais determinísticas para permitir verificar as recomendações com dados sintéticos. [Roadmap](../ROADMAP.md) · [Estratégia de IA](../../ai/AI_STRATEGY.md)

| Rastreabilidade | Comportamento |
| --- | --- |
| `RP-005`, `RF-006`, `RN-023` | Em Obrigações, o titular pode marcar o compromisso como essencial, flexível, opcional ou sem classificação. Registros existentes recebem o estado sem classificação. A edição de importância também fica disponível para despesas já conciliadas. |
| `RF-012`, `Q-014` | A visão mensal explica vencimentos em aberto, indica lacunas de cobertura e sugere revisão de despesas flexíveis ou opcionais com valores conhecidos na competência selecionada. As sugestões incluem a referência à visão ou ao filtro que originou os dados. |
| `RP-006`, `RN-015`, `RN-023`, `RN-025`, `RN-026`, `RN-030` | Os indicadores usam os valores registrados em centavos. Despesas essenciais ficam fora das sugestões de revisão de gastos. Vencimentos com valor desconhecido são indicados sem valor inventado e cobertura parcial vem com as datas disponíveis. A decisão continua com o usuário. |
| `SEC-001`, `PRIV-001`, `PRIV-002` | O contexto de recomendações recebe totais, contagens, cobertura e classificações da sessão autorizada. O cálculo e a apresentação ocorrem dentro do FinSight. |

## Validação local

Com o runtime e o PostgreSQL disponíveis, aplique a migration, gere o build e rode a suíte:

```bash
docker compose -f compose.yaml -f compose.runtime.yaml run --rm runtime sh -ec '
  php artisan migrate
  npm run build
  php artisan test
'
```

Na aplicação, marque uma despesa sintética como **Opcional** em **Obrigações**. Abra a **Visão mensal** na competência da despesa. A recomendação exibe a quantidade e o valor registrado e abre as despesas filtradas àquele mês. Altere a mesma despesa para **Essencial** e confira a atualização das sugestões. Uma conta com extratos de parte do mês exibe as datas cobertas e um acesso aos documentos.

## Estado da execução

A interface e as regras locais estão implementadas. Foram verificadas a sintaxe e a formatação PHP, os tipos e o lint Vue e seis cenários das regras. Um diagnóstico isolado em PostgreSQL 17 verificou o estado padrão dos registros existentes e as agregações de exemplo. A migration, o build e os testes integrados no runtime aprovado com PostgreSQL 18 ainda precisam de execução. O daemon Docker está inacessível no terminal desta sessão. [Status do projeto](../PROJECT_STATUS.md)

## OPEN · Uso de fornecedor de IA

A integração com modelo, escolha de fornecedor, regras de envio e retenção, custos, limites e avaliação do modelo dependem das decisões em `Q-012` a `Q-014`. Os testes locais de recomendações formam uma referência para avaliar uma implementação futura com IA. [Avaliação de IA](../../ai/AI_EVALUATION.md) · [Privacidade de dados](../../security/DATA_PRIVACY.md)
