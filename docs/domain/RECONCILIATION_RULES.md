# Regras de conciliação

## CONFIRMED · Revisão de ambiguidades

Apresentar correspondências ambíguas ao usuário para revisão (`RP-007`). A experiência deve manter o controle manual e preservar o histórico das informações. [Requisitos do produto](../product/PRD.md)

## PROPOSED · Situações e evidências

| Situação | Evidências candidatas | Efeito esperado ou decisão de revisão |
| --- | --- | --- |
| Contracheque e crédito bancário | Valor líquido, pagador, conta, competência e data do crédito. | Representar o mesmo recebimento nos indicadores pertinentes e preservar a discriminação do contracheque (`RN-007`, `RN-027`). |
| Fatura de cartão e pagamento no extrato | Total ou valor pago, vencimento, data do débito e contexto do cartão. | Associar o débito à liquidação da fatura, preservando as compras e o efeito de caixa aplicável (`RN-003`, `RN-014`). |
| Boleto e comprovante | Beneficiário, referências de cobrança, valor e data. | Associar a evidência à obrigação e, quando disponível, ao débito. Múltiplos comprovantes de um único pagamento devem preservar suas origens (`RN-007`, `RN-021`). |
| Financiamento e débito | Compromisso associado, valor da parcela, data e indicação de débito. | Relacionar a movimentação à parcela aplicável. Valor previsto e baixa realizada têm tratamentos distintos (`RN-006`, `RN-028`). |
| Transferência entre contas próprias | Contas de titularidade conhecida, sentidos opostos, valor e datas compatíveis. | Preservar as movimentações de cada conta e tratar o par como transferência interna no indicador de consumo (`RN-002`). |
| Estorno e movimento original | Sinal contrário, valor, contexto da conta e referências disponíveis. | Preservar o original, manter vínculo com o ajuste e encaminhar estornos sem alvo seguro para revisão (`RN-005`). |
| Compromisso manual e movimento importado | Período, categoria, descrição, valor e forma de pagamento, conforme conhecido. | Vincular ou complementar o registro existente quando sustentado por evidência (`RN-007`, `RN-019`, `RN-022`, `RN-027`). |

Comparar valores na mesma moeda, considerando o papel de cada data, o sentido da movimentação, a conta, as referências disponíveis e diferenças explicáveis. Valor e data coincidentes podem se repetir. Quando houver candidatos concorrentes, campos críticos ausentes ou divergência sem explicação, mostrar os motivos e oferecer confirmação, rejeição ou adiamento.

Separar a identificação de um documento repetido da tentativa de associar um mesmo evento representado em fontes diversas. Preservar origens, alterações e reversões de vínculos, inclusive em reprocessamentos. Garantir que o mesmo evento entre uma vez no indicador aplicável, levando em conta as perspectivas de caixa e competência ainda a definir.

## OPEN · Critérios de confirmação

Definir janelas por tipo, tolerâncias, critérios mínimos, efeito de correções, relações entre evidências e tratamento de pagamentos parciais, encargos e estornos sem origem conhecida. [Q-005 a Q-009](../discovery/OPEN_QUESTIONS.md) · [Regras financeiras](FINANCIAL_RULES.md)
