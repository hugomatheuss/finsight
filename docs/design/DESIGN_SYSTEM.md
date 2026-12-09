# Design system

## PROPOSED · Direção inicial

O sistema de design deve favorecer leitura de valores, datas, estados e fontes em diferentes tamanhos de tela. Os componentes abaixo são candidatos derivados das jornadas, com prioridade a validar. [Jornadas de usuário](../product/USER_JOURNEYS.md)

| Elemento | Comportamento a validar |
| --- | --- |
| Formulário | Rótulos explícitos, identificação dos campos necessários por tipo, validação junto ao campo e recuperação sem perda de dados inseridos. |
| Exibição de valores e datas | Moeda visível quando pertinente, leitura consistente de sinais e separação de competência, compra, vencimento e pagamento. |
| Estado documental | Texto e sinal visual para processamento, resultado parcial, revisão, conclusão ou falha com ação disponível. |
| Revisão de evidências | Dado extraído e fonte apresentados juntos quando possível, com marcação de lacunas e conflitos. |
| Lista ou tabela de registros | Ordenação e filtros claros, preservação dos campos essenciais em telas pequenas e acesso ao detalhe. |
| Indicadores e gráficos | Título informativo, período, unidade, cobertura e alternativa textual ou tabular para leitura. |
| Resumo de recomendações | Evidência de referência, contexto, limitação e ação que cabe ao usuário. |
| Feedback assíncrono | Atualizações perceptíveis por tecnologia assistiva, preservação do foco e instruções de recuperação. |

As fundações a estudar incluem tipografia legível, contraste, foco, espaçamento, layout adaptável e tratamento consistente de estados. Estados que dependem de cor devem ter identificação adicional.

## OPEN · Decisões de design

Definir identidade visual, tokens, biblioteca de componentes, escala tipográfica e padrões de visualização após validar as jornadas prioritárias. Tailwind CSS, shadcn-vue e Apache ECharts seguem como candidatos. [Princípios de experiência](UX_PRINCIPLES.md) · [Tecnologias candidatas](../architecture/TECHNOLOGY_CANDIDATES.md)
