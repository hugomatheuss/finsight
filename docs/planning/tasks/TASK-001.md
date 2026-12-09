# TASK-001 · Recorte da primeira validação pessoal

## CONFIRMED · Escopo autorizado

Detalhar documentalmente um fluxo em que o usuário cadastra uma obrigação com dados parciais, revisa um boleto, acompanha o mês e concilia um débito no extrato. O recorte deriva da proposta da `TASK-000` e refina `BL-001`. Em **8 de dezembro de 2026**, o responsável pelo projeto aprovou o recorte, os campos mínimos e os critérios de aceite com a mensagem «aprovados», em resposta à entrega da `TASK-002`. A aprovação se aplica à primeira validação pessoal. [Proposta de origem](TASK-000.md) · [TASK-002](TASK-002.md) · [Backlog](../BACKLOG.md)

As diretrizes de cadastro manual com dados parciais (`RP-002`), suporte do produto a PDF e imagens (`RP-003`), revisão de ambiguidades (`RP-007`) e dados sintéticos em testes (`SEC-010`) se aplicam à tarefa. [Requisitos do produto](../../product/PRD.md) · [Requisitos de segurança](../../security/SECURITY_REQUIREMENTS.md)

## CONFIRMED · Cobertura da primeira validação

| Entrada | Cobertura candidata | Justificativa |
| --- | --- | --- |
| Cadastro no produto | Compromisso de condomínio, uma ocorrência manual em aberto e uma conta corrente escolhida para o extrato. | Permite iniciar com lacunas e seguir o mesmo registro até a baixa. |
| Boleto de condomínio · `DOC-005` | Um layout sintético de PDF digital com camada de texto, cobrança individual em BRL, componentes discriminados e quadro coletivo. | Exercita a identificação da cobrança correta e o vínculo com uma obrigação existente. |
| Extrato bancário · `DOC-004` | Um layout sintético de PDF digital com camada de texto, em BRL, de uma conta corrente, com intervalo explícito e linhas de débito efetivado. | Exercita cobertura parcial, distinção entre movimentos e previsões e conciliação com débito observado. |

A validação usa layouts sintéticos conhecidos. PDFs digitalizados ou protegidos, imagens, CSV e OFX ficam `DEFERRED` para este ensaio. O suporte a PDFs e imagens é diretriz do produto. Pagamentos parciais, conversão de moeda, recorrência automática, cartões e recomendações por IA também ficam para recortes posteriores. [Catálogo de documentos](../../discovery/DOCUMENT_CATALOG.md) · [Escopo preliminar do MVP](../../product/MVP_SCOPE.md)

## CONFIRMED · Dados mínimos e efeitos da revisão no ensaio

| Etapa | Dados e evidências | Resultado esperado |
| --- | --- | --- |
| Cadastrar compromisso e ocorrência | Nome do compromisso e direção de despesa. Para a ocorrência deste ensaio, vínculo com o compromisso e competência informada pelo usuário. Valor, vencimento, conta para pagamento e documento são opcionais no cadastro. | Salvar a ocorrência com lacunas explícitas. Exibi-la para acompanhamento e eventual complementação. O mês informado indica competência. |
| Revisar o boleto | Cobrança individual, moeda e vencimento identificados. Conservar fonte dos campos, competência quando explícita, descrição ou beneficiário e componentes quando disponíveis. | Propor atualização na obrigação escolhida pelo usuário. Após revisão, valor individual, moeda e vencimento confirmados permitem incluí-la no indicador de valores a pagar por vencimento. Divergências e ausências ficam visíveis. |
| Revisar o extrato | Conta selecionada, data efetiva, valor, moeda e sentido do lançamento identificados. Conservar período coberto, descrição e referência da movimentação quando disponíveis. | Confirmar o débito realizado como transação observada, com fonte. Linhas agendadas seguem como previstas. Cobertura ausente é exibida como desconhecida. |
| Conciliar e baixar | Obrigação e débito efetivado revisados, mesmo valor em centavos e mesma moeda. Avaliar contexto do beneficiário ou referência da cobrança, conta quando conhecida e compatibilidade das datas. | Mostrar candidatos com evidências. Para o ensaio, concluir a baixa integral mediante confirmação de um débito compatível pelo usuário. A baixa vincula a obrigação e a transação existente e mantém as fontes. |

Uma opção de pagamento registrada no compromisso ou no boleto descreve como pagar. Para a baixa, a evidência é um débito efetivado e confirmado na revisão. Um candidato único pode ser sugerido quando houver contexto corroborante. Valor e proximidade temporal, por si sós, deixam o vínculo em revisão. O ensaio exercita datas plausíveis com exemplos determinados. Janelas gerais e tolerâncias permanecem em `Q-008`. [Regras de conciliação](../../domain/RECONCILIATION_RULES.md)

### Cenário sintético de referência

1. Cadastrar «Condomínio Exemplo» e uma obrigação da competência **abril de 2026**. Deixar valor, vencimento e documento em aberto.
2. Revisar um boleto com competência **abril de 2026**, vencimento em **10/05/2026** e total individual de **R$ 380,00**, composto por **R$ 340,00** de cota e **R$ 40,00** de fundo de reserva. O quadro coletivo exibe **R$ 18.000,00**. A revisão vincula o boleto à obrigação existente e confirma o total individual.
3. Importar um extrato de **01/05/2026 a 15/05/2026**. Ele contém um débito efetivado de **R$ 380,00** em **08/05/2026**, com descrição compatível com o beneficiário do boleto e a referência sintética de movimentação `MOV-A`.
4. Revisar a linha do extrato e confirmar a conciliação. O pagamento fica associado a `MOV-A` e à obrigação única. A obrigação passa a liquidada e o saldo em aberto desse item passa de **R$ 380,00** a **R$ 0,00**.

### Leitura mensal esperada

| Visão | Resultado para o cenário base |
| --- | --- |
| Competência de abril | Uma cobrança individual de **R$ 380,00**. A competência vem da ocorrência e da revisão do boleto. |
| Obrigações com vencimento em maio | Uma obrigação de **R$ 380,00**. A situação atual muda de pendente para liquidada com o débito confirmado. |
| Caixa observado de maio | Uma saída de **R$ 380,00** pela data efetiva do débito. A conciliação mantém a saída já observada e associa sua finalidade. |
| Cobertura do caixa | **Parcial**, de **01/05/2026 a 15/05/2026**, para a conta escolhida. Os dias restantes ficam sem cobertura comprovada. |

O boleto, seus componentes, a obrigação e o débito têm papéis diferentes na leitura. Os componentes explicam os R$ 380,00 já discriminados. O quadro coletivo permanece fora dos indicadores pessoais. As visões de competência, vencimento e caixa são consultadas separadamente. Ocorrências com valor desconhecido continuam visíveis como pendências de informação. [Regras financeiras](../../domain/FINANCIAL_RULES.md)

## CONFIRMED · Critérios de aceite do fluxo futuro

Cada variação parte do cenário base e modifica somente as entradas indicadas. Os critérios descrevem comportamentos observáveis para uma implementação futura. [Matriz de descoberta documental](../../discovery/DOCUMENT_TEST_MATRIX.md)

| ID | Caso sintético | Resultado observável | Rastreabilidade |
| --- | --- | --- | --- |
| `AC-001` | Cadastrar o compromisso com nome e direção e salvar a ocorrência com competência, deixando valor, vencimento e documento ausentes. | A ocorrência persiste, fica acessível para edição, explicita as lacunas e permanece fora dos totais monetários. Exibir o valor como desconhecido. | `RP-002`, `RF-004`, `RN-019`, `RN-030` |
| `AC-002` | Revisar o boleto com R$ 380,00 individuais, dois componentes e R$ 18.000,00 no quadro coletivo. | A mesma obrigação passa a ter valor de R$ 380,00 e vencimento em 10/05/2026. A revisão permite conferir a origem do total e dos componentes. O balancete fica fora dos indicadores e cada componente explica parte do total. | `DT-005`, `RF-002`, `RF-007`, `RN-007`, `RN-009`, `RN-011`, `RN-012` |
| `AC-003` | Revisar a sugestão de vínculo com o débito efetivado `MOV-A` e confirmá-la. | A sugestão indica o valor, a data e o contexto do beneficiário. A confirmação vincula um pagamento e um débito à obrigação liquidada. O valor em aberto do item vai a R$ 0,00 e o caixa mantém uma saída de R$ 380,00. | `RF-008`, `RF-009`, `RF-010`, `RN-021`, `RN-027` |
| `AC-004` | Substituir a descrição por texto genérico e incluir `MOV-B`, segundo débito efetivado de R$ 380,00 no mesmo dia, também genérico e com referência distinta. | Exibir os dois candidatos e a falta de evidência que os distingue para a obrigação. Ao adiar a decisão, a obrigação continua em aberto. Os débitos são transações distintas e somam R$ 760,00 de saída observada no ensaio. | `DT-008`, `RP-007`, `RF-009`, `RN-027` |
| `AC-005` | Reenviar o boleto e o extrato e importar outro extrato do mesmo layout, com intervalo sobreposto e repetição da linha de `MOV-A` com a mesma referência. | O reenvio do arquivo e a repetição da movimentação em outra fonte são reconhecidos separadamente. A obrigação, a transação e a baixa mantêm a contagem do cenário base. A associação com a nova fonte é rastreável. | `DT-011`, `RN-011`, `RN-022`, `RN-027` |
| `AC-006` | Consultar abril e maio depois da conciliação do cenário base. | Abril exibe R$ 380,00 por competência. Maio exibe a obrigação liquidada entre os vencimentos e R$ 380,00 de saída observada em caixa. A cobertura de 01/05 a 15/05 aparece como parcial junto ao caixa de maio. | `DT-012`, `RF-008`, `RN-014`, `RN-015`, `RN-025` |
| `AC-007` | Substituir `MOV-A` por um débito agendado para a mesma data e no mesmo valor. | O agendamento aparece como previsto. A obrigação permanece em aberto e a linha acrescenta zero ao total de saídas efetivadas. | `DT-004`, `RF-010`, `RN-006`, `RN-028` |
| `AC-008` | Antes da baixa, vincular segunda versão do boleto da mesma competência com a cota corrigida para R$ 350,00 e total individual de R$ 390,00. | A revisão mostra a divergência de R$ 10,00 e as duas origens. Se o usuário confirmar a correção, a mesma obrigação passa a R$ 390,00 e preserva o histórico de R$ 380,00. O débito de R$ 380,00 segue sem baixa integral no ensaio. | `RF-007`, `RN-020`, `RN-022`, `RN-029` |
| `AC-009` | Usar um PDF protegido ou sem camada de texto legível no lugar do boleto base. | Exibir estado acionável de formato fora da cobertura e oferecer continuação manual. A obrigação e os dados já cadastrados permanecem disponíveis. | `DT-009`, `DT-010`, `RP-002`, `RF-002`, `SEC-007`, `Q-003` |

Para avaliar o ensaio, comparar a jornada com o registro manual das mesmas informações. Observar tempo até a revisão, campos redigitados, correções de valor e data, falsos vínculos e clareza sobre a cobertura. Duplicação de evento, baixa indevida e inclusão de valores coletivos são falhas de aceite para o ensaio. Metas quantitativas em amostras mais diversas dependem de aprovação. [Avaliação da IA](../../ai/AI_EVALUATION.md)

## OPEN · Questões além do recorte aprovado

| Questão | Decisão para o ensaio | O que precisa de decisão |
| --- | --- | --- |
| `Q-001`, `Q-016` | Validar um ciclo manual, documental e mensal em uma conta e para uma cobrança. | Definir os próximos cenários do MVP e seus critérios de sucesso. |
| `Q-002`, `Q-003`, `Q-011` | Usar dois layouts de PDF digital, com exemplos sintéticos de lacuna e formato fora da cobertura. | Validar as amostras quando forem produzidas. Definir limites de upload, critérios de qualidade mais amplos e tratamento de variantes protegidas ou digitalizadas. |
| `Q-004` | Distinguir campos de cadastro parcial, confirmação da cobrança e confirmação do movimento. | Decidir o tratamento de obrigações de competência desconhecida e de outros tipos. |
| `Q-005`, `Q-007`, `Q-008` | Limitar o ensaio a baixa integral confirmada e correspondência exata em BRL. | Definir janelas, tolerâncias, regras de baixa parcial, critérios de desfazer vínculo e tratamento de juros, diferenças e moedas em outros recortes. |
| `Q-006` | Exibir competência, vencimento e caixa em visões distintas, com cobertura explícita no extrato. | Definir o tratamento de históricos, comparações, intervalos descontínuos e cobertura de várias contas. |
| `Q-009` | Separar reenvio de arquivo de repetição de uma movimentação entre fontes. | Validar quais referências são confiáveis por layout, como distinguir linhas iguais sem referência e como resolver conflitos em reprocessamentos. |
| `Q-013` | Manter o ensaio em dados sintéticos. | Validar ciclo de vida, segurança e privacidade antes do uso de documentos reais. |

[Questões em aberto](../../discovery/OPEN_QUESTIONS.md) · [Privacidade de dados](../../security/DATA_PRIVACY.md)

## OUT_OF_SCOPE · Execução nesta tarefa

Implementação da aplicação, geração de documentos ou fixtures, extração automatizada, instalação de dependências, seleção de tecnologia, aceitação de ADRs e início de outra tarefa.

## Critérios de entrega documental

- Registrar primeira cobertura, campos mínimos por etapa, cenário e variações integralmente sintéticos, resultados por visão mensal e decisões para aprovação.
- Vincular critérios a requisitos, regras e testes de descoberta, mantendo o índice, o backlog e o status atualizados.
- Conferir links, referências, valores e datas do cenário. Registrar as verificações da entrega documental separadamente dos testes futuros do produto.

## Verificações da entrega

- Foram conferidos os links locais, a âncora de decisões, as tabelas e as referências aos identificadores da documentação.
- Foram conferidos em centavos os totais, a baixa integral, os dois débitos distintos e a correção da cobrança. As datas do cenário foram verificadas em relação à competência, ao vencimento e à cobertura do extrato.
- O conjunto de alterações se restringe a esta tarefa e às referências documentais relacionadas. Os nove critérios de aceite ficam para validação quando houver um fluxo implementado.
