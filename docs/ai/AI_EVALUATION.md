# Avaliação da IA

## PROPOSED · Método de avaliação

Montar um corpus exclusivamente sintético, com respostas esperadas por documento, campo, qualidade e condição de uso. Incluir ausência e zero explícito, valores parecidos, total divergente, cobertura parcial, evidências concorrentes e conteúdo não confiável. Registrar origem esperada e contabilizar lacunas, erros críticos e correções. [Matriz de testes](../discovery/DOCUMENT_TEST_MATRIX.md)

| Área | Medidas candidatas | Erros a observar |
| --- | --- | --- |
| Classificação de documentos | Precisão e cobertura por tipo e variante. | Tipo errado, classificação forçada para tipo desconhecido e roteamento inadequado. |
| Extração | Acurácia por campo, exatidão de valores e datas, qualidade do vínculo à fonte e taxa de revisão. | Campo inventado, sinal ou moeda errados, ausência interpretada como zero e totais de terceiros atribuídos ao usuário. |
| Conciliação | Precisão das sugestões, ambiguidades encaminhadas para revisão e correções. | Falso vínculo, duplicação ou omissão de evidência. |
| Financial Engine | Casos determinísticos com valores esperados e reprodução dos indicadores sob as mesmas entradas e regras. | Divergências de composição, arredondamento, data, cobertura ou dupla contagem. |
| AI Advisor | Referências corretas, consistência com indicadores e preferências, manejo de lacunas e clareza. | Dado inventado, recomendação descontextualizada, garantia de economia ou ação financeira autônoma. |
| Operação | Custo por documento, tempos de processamento, falhas e reprocessamentos. | Variações por método e formato, exposição de conteúdo e limites de utilização. |

Avaliar mudanças de parser, modelo, prompt ou contrato de saída no mesmo conjunto versionado. Registrar a configuração avaliada, as métricas e a origem das divergências. Verificar respostas estruturadas, regressões e resistência a instruções indevidas no conteúdo. Para recomendações, combinar avaliações automatizadas de referências e consistência com revisão humana de clareza e contexto.

A `TASK-006` usa regras locais para registrar uma referência determinística de recomendações sobre vencimentos, cobertura e importância declarada. As amostras sintéticas permitem comparar o alcance e a rastreabilidade de uma implementação futura com IA. [TASK-006](../planning/tasks/TASK-006.md)

## OPEN · Metas e amostras

Definir campos críticos por documento, tolerâncias, volumes do corpus, critérios de aprovação e limites de custo e latência. A avaliação será executada quando houver fluxos e dados sintéticos preparados. [Q-011, Q-012 e Q-014](../discovery/OPEN_QUESTIONS.md)
