# Privacidade de dados

## CONFIRMED · Diretrizes

| ID | Diretriz | Implicação para a descoberta |
| --- | --- | --- |
| `PRIV-001` | Minimizar o tratamento de dados pessoais, inclusive de terceiros em documentos. | Identificar a finalidade dos campos e distinguir a informação individual de conteúdo coletivo ou acessório. |
| `PRIV-002` | Minimizar e mascarar dados desnecessários antes do envio a serviços externos. | Levantar o contexto mínimo de extração ou recomendação e avaliar o tratamento e a retenção pelo fornecedor antes da escolha. |
| `PRIV-003` | Prever retenção, exclusão, exportação e auditoria com privacidade. | Considerar originais, derivados, versões, backups, exportações, metadados de auditoria e conteúdo transitório de processamento. |
| `PRIV-004` | Considerar adequação à LGPD e usar exclusivamente dados sintéticos em testes. | Validar obrigações e decisões de tratamento com o responsável antes de operar com dados reais. |

Documentos, extrações e recomendações podem expor valores, hábitos financeiros e dados de terceiros. Aplicar acesso privado e prevenir vazamento em rastreamento de falhas, logs e integrações. O balanço coletivo descrito em `DOC-005` é um caso para separar informação necessária da informação acessória. [Requisitos de segurança](SECURITY_REQUIREMENTS.md) · [Catálogo de documentos](../discovery/DOCUMENT_CATALOG.md)

## PROPOSED · Inventário para aprofundamento

| Etapa | Dados a avaliar | Ponto de decisão |
| --- | --- | --- |
| Recepção | Original, metadados de upload e senha de PDF quando aplicável. | Acesso privado, tratamento transitório, volume e duração. |
| Extração e revisão | Texto, imagens derivadas, fontes de campos, versões e correções. | Minimizar dados retidos, separar informações de terceiros e controlar acesso às evidências. |
| Conciliação e análise | Registros consolidados, indicadores e preferências. | Delimitar contexto de uso e exibir a cobertura e as origens necessárias. |
| Fornecedor de IA | Contexto enviado, resposta e metadados operacionais. | Minimização, mascaramento, retenção, exclusão e eventual reutilização pelo fornecedor. |
| Exclusão e exportação | Originais, derivados, versões e cópias relacionadas. | Escopo da exportação, prazos, tratamento de backups e auditoria proporcional. |

## OPEN · Política de ciclo de vida

Definir finalidade, base de tratamento, responsabilidades, prazos, procedimentos para solicitações do titular, tratamento de backups e condições para serviços externos. Especificar como preservar a rastreabilidade de origem durante a retenção ou a exclusão, conforme as regras aprovadas. [Q-012 e Q-013](../discovery/OPEN_QUESTIONS.md) · [Estratégia de IA](../ai/AI_STRATEGY.md)
