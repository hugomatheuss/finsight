# Matriz de testes de documentos

## PROPOSED · Casos para avaliação futura

Os casos são especificações para amostras sintéticas ainda a construir. A matriz registra a expectativa inicial e serve como referência de avaliação quando houver um mecanismo de extração. Os critérios de aceite aprovados para o primeiro fluxo de boleto e extrato constam na `TASK-001`. [Catálogo](DOCUMENT_CATALOG.md) · [Avaliação da IA](../ai/AI_EVALUATION.md) · [TASK-001](../planning/tasks/TASK-001.md)

| ID | Amostra sintética | Resultado esperado | Rastreabilidade |
| --- | --- | --- | --- |
| `DT-001` | Screenshot de financiamento imobiliário com saldo, parcela, seguro e taxa. | Extrair campos independentes, preservar fonte e data de referência ou marcar data ausente. | `DOC-001`, `RN-008`, `RN-011`, `RN-016`, `RN-017` |
| `DT-002` | Screenshot de lançamento do FIES com descrição ambígua e sem contrato. | Recuperar data, valor e descrição, marcando conclusão contratual e divisão de componentes como desconhecidas. | `DOC-002`, `RN-010`, `RN-016`, `RN-030` |
| `DT-003` | Screenshot de financiamento veicular com próxima parcela e pagamento agendado. | Preservar informação de vencimento e parcelas restantes. Apresentar situação prevista, sem baixa como pagamento realizado. | `DOC-003`, `RN-006`, `RN-028` |
| `DT-004` | Extrato PDF multipágina com saldos, estorno, crédito de empréstimo, transferência própria e lançamento futuro. | Distinguir os tipos e a posição de saldo. Preservar sinais, páginas e cobertura. Sugerir vínculos de estorno e transferência quando houver evidência. | `DOC-004`, `RN-002`, `RN-004`–`RN-006`, `RN-011`, `RN-015` |
| `DT-005` | Boleto com cobrança individual, itens discriminados e totais do condomínio. | Extrair o devido e sua composição. Excluir os totais coletivos dos indicadores pessoais. | `DOC-005`, `RN-009`, `RN-012` |
| `DT-006` | Fatura com limite, compra parcelada, moeda estrangeira, encargos, parcelas futuras e débito no extrato. | Distinguir limite, compras, obrigação, encargos e projeções. Conservar moedas e conciliar o débito sem duplicar consumo. | `DOC-006`, `RN-001`, `RN-003`, `RN-014`, `RN-016`, `RN-028` |
| `DT-007` | Contracheque e extrato com crédito correspondente. | Separar componentes do contracheque e propor a correspondência com o crédito líquido. Contabilizar o evento uma vez no indicador aplicável. | `RF-009`, `RN-007`, `RN-027` |
| `DT-008` | Boleto, comprovante e transação de mesmo valor, mais um pagamento alternativo compatível. | Preservar evidências, mostrar candidatos e solicitar revisão antes de concluir a correspondência ambígua. | `RP-007`, `RN-021`, `RN-027` |
| `DT-009` | PDF digitalizado e variantes JPG, JPEG, PNG e WEBP com baixa legibilidade. | Extrair os campos legíveis nos formatos aprovados e sinalizar os ilegíveis com indicação de origem. | `RP-003`, `RN-010`, `RN-011`, `RN-030` |
| `DT-010` | PDF protegido, senha ausente ou incorreta e fluxo com senha válida se aprovado. | Exibir estado acionável de acordo com a política definida. Manter a senha fora dos dados extraídos e dos logs. | `RF-002`, `SEC-009`, `Q-003` |
| `DT-011` | Mesmo arquivo reenviado, processamento interrompido e extrato sobreposto com nome diferente. | Diferenciar repetição de arquivo de sobreposição de eventos. Preservar o histórico e evitar duplicação quando a execução for retomada. | `RN-022`, `RN-027`, `Q-009` |
| `DT-012` | Valor vazio, valor zero explícito, divergência de total e documento cobrindo parte do mês. | Distinguir ausência de zero, apontar a divergência e expor a cobertura. | `RN-015`, `RN-025`, `RN-030` |
| `DT-013` | Documento com instruções indevidas no texto e arquivo com extensão incompatível com o conteúdo. | Tratar instruções como conteúdo, encaminhar divergências de upload conforme a política e evitar exposição de dados. | `SEC-007`, `SEC-008`, `SEC-009` |
| `DT-014` | Demonstrativo atualizado com saldo diferente, data de referência nova e compromisso já cadastrado. | Sugerir vínculo e manter a posição anterior rastreável. | `RN-017`, `RN-020`, `RN-022` |
| `DT-015` | Uma obrigação e dois comprovantes de possíveis pagamentos parciais. | Preservar evidências e encaminhar a situação à revisão até que as regras de baixa parcial sejam definidas. | `RN-021`, `RN-029`, `Q-005` |
| `DT-016` | Arquivos CSV e OFX sintéticos com linhas válidas e inválidas. | Se aprovados, preservar origem por linha, moeda e período e sinalizar valores inválidos para revisão. | `RF-002`, `RN-011`, `Q-002` |
| `DT-017` | Conta de consumo com valor distinto do mês anterior e compromisso manual existente. | Sugerir vínculo preservando variação, competência e histórico. | `RF-007`, `RN-013`, `RN-014`, `RN-022` |

## OPEN · Critérios de execução

Definir prioridade dos casos, quantidade de variantes, tolerâncias por campo crítico e limites de qualidade antes da automação. Os casos de PDF protegido e formatos estruturados dependem da cobertura aprovada. [Questões abertas](OPEN_QUESTIONS.md)
