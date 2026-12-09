# Estratégia de extração

## PROPOSED · Seleção do método

| Abordagem | Onde avaliar | Ponto de atenção |
| --- | --- | --- |
| Extração convencional de texto | PDF digital com camada de texto legível. | Ordem de leitura, páginas, tabelas e valores fragmentados. |
| OCR | PDF digitalizado e imagens. | Resolução, rotação, cortes e confusão entre dígitos e separadores. |
| Modelos multimodais | Screenshot ou documento cujo layout seja necessário à interpretação. | Precisão por região, custo, latência e minimização de dados externos. |
| Interpretação semântica | Associar campos a conceitos e papéis de datas ou valores. | Ambiguidades, ausência de dados e validação de structured outputs. |
| Parsers especializados | Formatos estruturados ou layouts estáveis com benefício comprovado. | Cobertura, manutenção e detecção de mudanças de layout. |

O fluxo candidato começa pela validação do upload, identifica a variante e o tipo do documento e seleciona a abordagem aplicável. A saída separa observações, campos desconhecidos, contexto e localização da fonte. A normalização e a validação verificam unidades, moeda, datas, totais e consistência antes da revisão. O usuário pode corrigir valores e escolher como vincular ou registrar a informação.

Uma execução pode terminar com informações parciais ou falha acionável. O reprocessamento preserva a versão anterior, o resultado novo e as decisões do usuário, permitindo retomar o fluxo sem duplicar eventos. O conteúdo do documento é tratado como dado não confiável durante a extração, inclusive quando contém instruções.

[Mapeamento de campos](../discovery/DOCUMENT_FIELD_MAPPING.md) · [Matriz de testes](../discovery/DOCUMENT_TEST_MATRIX.md) · [Requisitos de segurança](../security/SECURITY_REQUIREMENTS.md)

## OPEN · Contratos e operação

Aprovar tipos iniciais, tratamento de PDFs protegidos, critérios para escolher ou combinar métodos, revisão de campos críticos e estratégia de versionamento de configurações, prompts e resultados. Avaliar representação de origem por formato e limites de reprocessamento. [Q-002, Q-003, Q-009, Q-011 e Q-012](../discovery/OPEN_QUESTIONS.md)
