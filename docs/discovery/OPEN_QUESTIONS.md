# Questões em aberto

## OPEN · Decisões e investigações

| ID | Questão | Evidência ou decisão esperada | Referências |
| --- | --- | --- | --- |
| `Q-001` | Quais jornadas e indicadores são suficientes para validar o uso pessoal? | Avaliar o cenário aprovado, definir próximos cenários e estabelecer metas de esforço manual e qualidade para amostras mais amplas. | `RF-002`, `RF-008`, `RF-012` |
| `Q-002` | Quais variantes de PDF e imagem, layouts e formatos estruturados entram após os dois layouts aprovados? | Ordenar a ampliação por utilidade e risco. Decidir em que etapa avaliar CSV e OFX. | `RP-003`, `RF-002`, `DOC-001` a `DOC-006` |
| `Q-003` | Como tratar PDFs protegidos, documentos ilegíveis e arquivos grandes? | Definir formatos suportados, recuperação no fluxo, limites e eventual manuseio temporário de senha. | `RF-002`, `SEC-007`, `SEC-009`, `DT-010` |
| `Q-004` | Quais campos mínimos identificam um compromisso de cada tipo e quais lacunas bloqueiam a consolidação? | Definir requisitos por tipo, distinguir cadastro parcial de confirmação de valores e validar conceitos do domínio. | `RF-004`, `RN-010`, `RN-019`, `RN-030` |
| `Q-005` | Como tratar pagamentos parciais, multas, juros de mora, antecipações e renegociações? | Especificar saldos em aberto, efeitos nas datas e no histórico, e critérios de baixa. | `RF-010`, `RN-021`, `RN-029` |
| `Q-006` | Qual a base temporal de cada indicador do mês? | Definir competência, caixa, tratamento de cobertura parcial e relação entre compras no cartão e pagamento da fatura. | `RF-008`, `RN-003`, `RN-014`, `RN-015` |
| `Q-007` | Como tratar moedas, conversão, arredondamento e sinais? | Acordar regras determinísticas e exemplos para originais em moeda estrangeira, valor faturado e componentes. | `DOC-006`, `RN-016`, `RN-024`, `RN-025` |
| `Q-008` | Quais conciliações entram no MVP e quando pedir revisão? | Acordar evidências mínimas, janelas de data, tolerâncias, tratamento de concorrência entre candidatos e critérios para desfazer vínculos. | `RF-009`, `RP-007`, `RN-002` a `RN-005` |
| `Q-009` | Como detectar envio repetido, períodos sobrepostos e resultados conflitantes de processamento? | Definir identidade documental e identidade de eventos, controle de repetição e precedência com preservação histórica. | `RF-002`, `RF-007`, `RN-022`, `RN-027` |
| `Q-010` | Quando e como aprender com correções do usuário? | Definir escopo por usuário, revisão de preferências e tratamento de classificações conflitantes. | `RF-005`, `RF-012`, `RN-018` |
| `Q-011` | Quais estratégias de extração e níveis de qualidade são suficientes? | Definir corpus sintético, metas para campos críticos, critérios de revisão e versão de referência do processo. | `RF-002`, `DT-001` a `DT-017` |
| `Q-012` | Quais custos, latências e limites de uso são aceitáveis e em que condições IA externa pode ser usada? | Definir orçamento, limites, condições de escalonamento, privacidade, retenção e critérios de avaliação técnica e contratual de fornecedores. | `RF-002`, `RF-012`, `SEC-003`, `PRIV-002` |
| `Q-013` | Qual é a política de retenção, exclusão, exportação e auditoria? | Definir ciclo de vida de originais, derivados, versões e backups. Validar requisitos da LGPD com o responsável antes de operar com dados reais. | `SEC-006`, `PRIV-001` a `PRIV-004` |
| `Q-014` | Como explicar recomendações e suas limitações? | Validar formato, período, cobertura, referência aos indicadores e respeito à importância declarada. | `RP-005`, `RP-006`, `RF-012`, `RN-023` |
| `Q-015` | Quais ajustes operacionais serão necessários além do ensaio local? | Validar a fila de banco no ensaio e avaliar proteção, retenção e recuperação para uso posterior com dados reais. [TASK-002](../planning/tasks/TASK-002.md) · [TASK-004](../planning/tasks/TASK-004.md) | `TECH-001` a `TECH-016` |
| `Q-016` | Qual papel inicial das contas financeiras e quais recursos de planejamento cabem no MVP? | Delimitar contas, cartões e transferências, além de recorrências, parcelas, calendário e projeções essenciais. | `RF-003`, `RF-008`, `RF-011` |

A `TASK-001` registra o recorte aprovado de boleto e extrato e as questões que permanecem em aberto para os demais cenários. [Questões além do recorte aprovado](../planning/tasks/TASK-001.md#open--questões-além-do-recorte-aprovado)

[Requisitos do produto](../product/PRD.md) · [Backlog preliminar](../planning/BACKLOG.md) · [Regras financeiras](../domain/FINANCIAL_RULES.md) · [Tecnologias candidatas](../architecture/TECHNOLOGY_CANDIDATES.md)
