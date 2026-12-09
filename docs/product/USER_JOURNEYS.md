# Jornadas de usuário

## PROPOSED · Fluxos para validar

| Jornada | Fluxo principal | Variação para validar |
| --- | --- | --- |
| Cadastro manual · `RF-004`, `RF-005`, `RF-006` | O usuário cadastra uma despesa de internet, registra o que conhece e pode indicar importância, categoria e etiquetas. | Se desconhecer o valor ou o vencimento, consegue registrar o compromisso e voltar para completá-lo. |
| Importação e revisão · `RF-002`, `RF-007` | O usuário envia um PDF ou imagem, acompanha o processamento, confere os campos e confirma a informação ou o vínculo sugerido. | Um PDF protegido, ilegível ou incompleto permite instrução de recuperação, correção manual ou registro parcial, conforme o formato suportado. |
| Complemento de compromisso · `RF-004`, `RF-007` | O usuário vincula uma imagem com saldo devedor atualizado a um financiamento existente. O sistema indica a data de referência e torna o histórico consultável. | Se houver dois financiamentos compatíveis, o usuário escolhe o compromisso correto ou guarda o documento para revisão posterior. |
| Conciliação · `RF-008`, `RF-009`, `RF-010` | O usuário importa fatura e extrato, confere o pagamento sugerido e acompanha a situação da obrigação. | Se dois débitos forem compatíveis, o usuário revisa as alternativas, recusa a sugestão ou adia a decisão. |
| Fechamento mensal · `RF-008`, `RF-010` | O usuário consulta receitas, despesas, saldos e obrigações e abre os lançamentos que sustentam os indicadores. | Se o extrato cobrir apenas parte do mês, a cobertura aparece junto dos indicadores e da comparação. |
| Planejamento e recomendação · `RF-011`, `RF-012` | O usuário consulta parcelas futuras e entende uma sugestão contextualizada de economia a partir dos dados do mês e de suas prioridades. | Uma despesa marcada como essencial mantém essa prioridade. Se os dados forem parciais, a orientação indica a limitação. |

Os fluxos são candidatos para descoberta. As opções de revisão devem preservar o controle manual e permitir retomar pendências. [Princípios de experiência](../design/UX_PRINCIPLES.md) · [Regras de conciliação](../domain/RECONCILIATION_RULES.md)
