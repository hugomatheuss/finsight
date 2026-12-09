# Regras financeiras

## PROPOSED · Regras candidatas

As regras abaixo mantêm os identificadores fornecidos na descoberta. Os detalhes de aplicação e os casos de exceção serão validados no aprofundamento do domínio. [Modelo conceitual](DOMAIN_MODEL.md) · [Questões abertas](../discovery/OPEN_QUESTIONS.md)

| ID | Regra candidata |
| --- | --- |
| `RN-001` | Limite de crédito não representa renda disponível. |
| `RN-002` | Transferências entre contas próprias não representam despesas de consumo. |
| `RN-003` | Pagamentos de faturas não devem duplicar as compras correspondentes. |
| `RN-004` | Crédito contratado não representa receita salarial. |
| `RN-005` | Estornos devem ser relacionados às operações originais quando possível. |
| `RN-006` | Lançamentos futuros não representam pagamentos realizados. |
| `RN-007` | Uma mesma obrigação pode aparecer em vários documentos. |
| `RN-008` | Saldo devedor não equivale necessariamente à soma nominal das parcelas restantes. |
| `RN-009` | Despesas podem possuir componentes e subcategorias. |
| `RN-010` | Informações desconhecidas não devem ser inventadas. |
| `RN-011` | Informações extraídas devem ser rastreáveis à fonte. |
| `RN-012` | Documentos podem conter dados financeiros de terceiros que não pertencem ao usuário. |
| `RN-013` | Despesas recorrentes podem variar de valor. |
| `RN-014` | Data de compra, competência, vencimento e pagamento são conceitos distintos. |
| `RN-015` | Análises mensais devem considerar a cobertura temporal dos documentos disponíveis. |
| `RN-016` | Juros, impostos, taxas e amortização devem ser identificados separadamente quando disponíveis. |
| `RN-017` | Saldos, limites e informações contratuais devem possuir data de referência. |
| `RN-018` | Classificações corrigidas pelo usuário poderão orientar classificações futuras. |
| `RN-019` | Documentos não são obrigatórios para cadastros manuais. |
| `RN-020` | Um compromisso poderá possuir múltiplos documentos vinculados. |
| `RN-021` | Uma obrigação poderá possuir múltiplas evidências de pagamento. |
| `RN-022` | Novos documentos não deverão sobrescrever silenciosamente informações históricas. |
| `RN-023` | Recomendações deverão respeitar as prioridades financeiras informadas pelo usuário. |
| `RN-024` | Valores monetários não deverão utilizar representação de ponto flutuante para cálculos financeiros oficiais. |
| `RN-025` | Cálculos financeiros oficiais deverão ser determinísticos, reproduzíveis e testáveis. |
| `RN-026` | A IA não deverá ser a fonte de verdade dos cálculos financeiros. |
| `RN-027` | Importações repetidas não deverão gerar registros financeiros duplicados. |
| `RN-028` | Informações previstas, estimadas e efetivamente realizadas deverão ser diferenciadas. |
| `RN-029` | Pagamentos parciais deverão ser considerados no levantamento futuro do domínio. |
| `RN-030` | Informações ausentes não deverão ser interpretadas automaticamente como valores iguais a zero. |

As regras candidatas devem ser ligadas a requisitos e testes de comportamento antes da implementação. [Regras de conciliação](RECONCILIATION_RULES.md) · [Matriz de testes de documentos](../discovery/DOCUMENT_TEST_MATRIX.md)
