# Mapeamento de campos de documentos

## PROPOSED · Mapeamento conceitual

Os mapeamentos associam informações observadas a conceitos candidatos do domínio. Tipos, disponibilidade e conversão ainda dependem de validação com amostras sintéticas. A efetivação de registros depende de evidência e das regras de revisão e conciliação. [Catálogo](DOCUMENT_CATALOG.md) · [Modelo conceitual](../domain/DOMAIN_MODEL.md)

| Evidência | Campos descritos e destino candidato | Validação e lacunas |
| --- | --- | --- |
| `DOC-001` | Saldo devedor → `FinancialSnapshot`. Prestação e vencimento → `FinancialObligation` candidata. Prazo restante → informação contratual. Seguro e taxa operacional → componentes da prestação. | Solicitar data de referência se ausente. Preservar valores discriminados e registrar a distinção entre posição de dívida e total nominal de parcelas (`RN-008`, `RN-016`, `RN-017`). |
| `DOC-002` | Data, valor e descrição → `ExtractedRecord` candidato a movimentação ou evidência complementar. | Confirmar o papel da data e a natureza do lançamento. Separar juros e amortização apenas quando discriminados. Manter os termos contratuais ausentes como desconhecidos (`RN-010`, `RN-014`, `RN-016`, `RN-030`). |
| `DOC-003` | Próxima parcela e vencimento → `FinancialObligation` candidata. Parcelas restantes → contexto de `Installment`. Forma de pagamento → contexto do compromisso. | Conferir o significado do número de parcelas restantes, inclusive se já inclui a próxima. Forma de pagamento por si só sinaliza como pagar (`RN-006`, `RN-028`). |
| `DOC-004` | Linhas de movimentação → `FinancialTransaction` candidata. Saldos → `FinancialSnapshot`. Agendamentos → informação prevista. Estornos e transferências → candidatos à `Reconciliation`. | Separar saldos, cabeçalhos e totais das linhas de movimentação. Conferir sinais, cobertura, duplicatas, transferências, estornos e natureza dos lançamentos futuros (`RN-002`, `RN-005`, `RN-006`, `RN-015`, `RN-027`). |
| `DOC-005` | Cobrança individual → `FinancialObligation`. Discriminação → componentes da despesa individual. Balancete coletivo → contexto documental. | Distinguir valores do usuário de totais coletivos. Somar componentes apenas dentro do escopo da cobrança individual, conferindo se o total já os inclui (`RN-009`, `RN-012`). |
| `DOC-006` | Compras → `FinancialTransaction` candidata. Total e vencimento da fatura, quando disponíveis → `FinancialObligation`. Parcelas futuras → planejamento. Taxas, juros e impostos → componentes. Valores internacionais → valor e moeda originais e valor faturado, se disponíveis. | Distinguir compra, período da fatura, vencimento e pagamento. Conferir a composição do total e remeter o pagamento à conciliação. Manter a moeda desconhecida como lacuna (`RN-003`, `RN-014`, `RN-016`, `RN-028`, `RN-030`). |

### Tratamento comum para revisão

- Preservar, quando disponível, o trecho extraído, o valor normalizado e a localização da evidência, como página e linha, região da imagem ou linha de um arquivo estruturado (`RN-011`).
- Distinguir valor desconhecido ou ilegível, zero explícito, inferência sujeita a confirmação e dado confirmado. Sinalizar conflitos de valor, moeda, data e totais (`RN-010`, `RN-025`, `RN-030`).
- Distinguir datas de compra, competência, vencimento e pagamento. Usar data de referência para saldos, limites e condições contratuais. Registrar a cobertura observada do documento (`RN-014`, `RN-015`, `RN-017`).
- Tratar cada registro extraído como observação rastreável. A revisão pode confirmá-lo como novo, vinculá-lo a um registro existente, guardá-lo como contexto ou descartá-lo da consolidação. Preservar o histórico de correções e de evidências (`RN-007`, `RN-020`, `RN-022`, `RN-027`).

[Regras financeiras](../domain/FINANCIAL_RULES.md) · [Estratégia de extração](../ai/EXTRACTION_STRATEGY.md)
