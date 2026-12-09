# Estratégia de inteligência artificial

## CONFIRMED · Diretrizes

A IA integra o produto por uma fronteira desacoplada de fornecedores. As recomendações devem se fundamentar nas informações financeiras disponíveis e nas preferências do usuário. São vedados dados inventados, garantias de economia e ações financeiras autônomas. [Requisitos do produto](../product/PRD.md)

## PROPOSED · Responsabilidades

| Responsabilidade | Entrada | Saída e limites |
| --- | --- | --- |
| `Document Intelligence` | Documento autorizado, contexto mínimo e instruções de extração. | Informações estruturadas com evidências, campos ausentes e conflitos, sujeitas a validação e revisão. Pode combinar extração convencional, OCR e interpretação semântica. |
| `Financial Engine` | Registros revisados, regras financeiras e período de análise. | Cálculos determinísticos, indicadores, projeções e validações reproduzíveis. Preserva a distinção entre previsto, estimado e realizado. |
| `AI Advisor` | Indicadores do Financial Engine, cobertura temporal, limitações e preferências do usuário. | Explicações e sugestões fundamentadas, com referências aos indicadores e às prioridades declaradas. Encaminha lacunas para revisão e deixa a decisão com o usuário. |

O Financial Engine é a referência proposta para cálculos oficiais (`RN-024` a `RN-026`). O AI Advisor pode explicar, por exemplo, um encargo ou uma recorrência detectada. A classificação de uma despesa como essencial, flexível, opcional ou ainda não classificada deve orientar sugestões de economia.

O desacoplamento deve permitir validar formatos de entrada e saída, registrar a origem das respostas e comparar abordagens. Os dados enviados a serviços externos devem ser minimizados e mascarados quando desnecessários. [Estratégia de extração](EXTRACTION_STRATEGY.md) · [Privacidade de dados](../security/DATA_PRIVACY.md)

## OPEN · Investigação

Precisão, custo por documento, latência, limites de uso, privacidade e retenção pelo fornecedor. Investigar structured outputs, versionamento de prompts, validação de respostas, rastreabilidade, proteção contra prompt injection e avaliação automatizada. Nenhum fornecedor foi selecionado. [Q-011 a Q-014](../discovery/OPEN_QUESTIONS.md) · [Avaliação da IA](AI_EVALUATION.md)
