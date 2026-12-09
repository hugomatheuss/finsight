# Catálogo de documentos

## CONFIRMED · Origem e limites do levantamento

O responsável pelo projeto forneceu descrições de seis documentos reais examinados fora do ambiente local. Elas constituem evidência exploratória preliminar. Os originais não integram este trabalho e os campos descritos ainda não foram validados por extração automatizada. Use apenas exemplos sintéticos para novos artefatos de documentação ou teste.

| ID | Documento descrito | Informações observadas | Uso candidato |
| --- | --- | --- | --- |
| `DOC-001` | Screenshot de financiamento imobiliário | Saldo devedor, prestação, prazo restante, vencimento, seguro e taxa operacional. | Complementar o financiamento e registrar uma posição de saldo referenciada no tempo. |
| `DOC-002` | Screenshot de lançamento relacionado ao FIES | Data, valor e descrição relacionada a juros ou amortização. Dados completos do contrato estavam ausentes. | Evidenciar uma movimentação e sugerir vínculo com um compromisso, se houver evidência suficiente. |
| `DOC-003` | Screenshot de financiamento veicular | Próxima parcela, parcelas restantes, vencimento e forma de pagamento. | Complementar o compromisso e informar a próxima obrigação. |
| `DOC-004` | Extrato bancário Itaú em PDF | Movimentações, saldos, transferências, pagamentos, créditos, estornos e lançamentos futuros. | Evidenciar movimentos, posições de saldo e lançamentos previstos para revisão e conciliação. |
| `DOC-005` | Boleto de condomínio em PDF | Cobrança individual, composição da despesa e informações do balancete coletivo. | Identificar a obrigação individual e seus componentes, mantendo o balancete coletivo fora dos totais pessoais. |
| `DOC-006` | Fatura de cartão de crédito Itaú em PDF | Compras, parcelas, encargos, transações internacionais e compromissos futuros. | Extrair compras, componentes, parcelas previstas e a obrigação da fatura para conciliação posterior. |

O mapeamento e os testes futuros registram hipóteses derivadas dessas descrições. [Mapeamento de campos](DOCUMENT_FIELD_MAPPING.md) · [Matriz de testes](DOCUMENT_TEST_MATRIX.md)

## PROPOSED · Cobertura a descobrir

| Família | Tipos candidatos | O que podem evidenciar |
| --- | --- | --- |
| Renda | Contracheques | Competência, componentes da renda e valor líquido para conciliação com créditos. |
| Movimentação de contas | Extratos bancários e screenshots de aplicativos | Movimentos, saldos, posições e projeções. Um documento pode ter vários registros. |
| Crédito e dívida | Faturas, contratos de financiamento, demonstrativos de saldo devedor, contratos de empréstimos e screenshots | Compras, encargos, condições contratuais, posição de dívida, parcelas e vencimentos. |
| Cobrança | Boletos bancários, contas de consumo e documentos de assinaturas e despesas recorrentes | Obrigações e seus componentes. O valor de uma recorrência pode variar. |
| Liquidação | Comprovantes de pagamento e de PIX | Evidências de pagamento ou transferência a vincular a movimentos e obrigações existentes. |

PDFs e imagens fazem parte do suporte previsto em `RP-003`. As variantes candidatas são PDF digital com camada de texto, PDF digitalizado, PDF protegido por senha, JPG, JPEG, PNG e WEBP. CSV e OFX são candidatos estruturados adicionais. A primeira cobertura por variante e a política de PDFs protegidos estão em aberto. [Requisitos do produto](../product/PRD.md) · [Questões abertas](OPEN_QUESTIONS.md)
