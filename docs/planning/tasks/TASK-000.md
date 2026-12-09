# TASK-000 · Descoberta e fundação documental

## CONFIRMED · Objetivo e escopo

Criar a fundação documental do FinSight e inicializar o Git local em `~/Projetos/finsight`. Registrar os requisitos originais, os candidatos, as evidências preliminares e as decisões pendentes de aprovação. [Visão do produto](../../product/PRODUCT_VISION.md) · [Índice e governança](../../INDEX.md)

| Entrega | Rastreabilidade |
| --- | --- |
| Governança, instruções para agentes e orientação inicial | [AGENTS.md](../../../AGENTS.md) · [README](../../../README.md) · [Índice](../../INDEX.md) |
| Visão, requisitos e priorização preliminar | `RP-001` a `RP-008`, `RF-001` a `RF-013`. [Requisitos do produto](../../product/PRD.md) · [MVP](../../product/MVP_SCOPE.md) |
| Descoberta documental e questões | `DOC-001` a `DOC-006`, `DT-001` a `DT-017`, `Q-001` a `Q-016`. [Catálogo](../../discovery/DOCUMENT_CATALOG.md) · [Matriz de testes](../../discovery/DOCUMENT_TEST_MATRIX.md) · [Questões abertas](../../discovery/OPEN_QUESTIONS.md) |
| Domínio e conciliação | `RN-001` a `RN-030`. [Modelo conceitual](../../domain/DOMAIN_MODEL.md) · [Regras financeiras](../../domain/FINANCIAL_RULES.md) |
| Arquitetura, tecnologias e IA | `TECH-001` a `TECH-016`. [Arquitetura](../../architecture/ARCHITECTURE.md) · [Registro de ADRs](../../architecture/adr/README.md) · [Estratégia de IA](../../ai/AI_STRATEGY.md) |
| Design, segurança e privacidade | `SEC-001` a `SEC-011`, `PRIV-001` a `PRIV-004`. [Experiência](../../design/UX_PRINCIPLES.md) · [Segurança](../../security/SECURITY_REQUIREMENTS.md) · [Privacidade](../../security/DATA_PRIVACY.md) |
| Planejamento preliminar | `BL-001` a `BL-009`. [Roadmap](../ROADMAP.md) · [Backlog](../BACKLOG.md) · [Status](../PROJECT_STATUS.md) |

## OUT_OF_SCOPE · Limites da TASK-000

Instalação de framework e dependências, criação de modelos, migrations, controllers, endpoints ou frontend, configuração de banco e containers, integração externa, implementação de funcionalidades e procura ou download de documentos financeiros. Repositórios remotos, commits, push, mudanças em outros projetos e início da próxima tarefa também estão fora deste escopo.

## Critérios de aceite

- Diretório exclusivo do projeto, repositório Git local e estrutura documental solicitada.
- Documentação coerente, em português brasileiro, com decisões e propostas em estados distintos, regras identificadas, questões registradas e referências internas válidas.
- Instruções operacionais para agentes, roadmap e backlog preliminares e proposta fundamentada para a tarefa seguinte.
- Entrega restrita à documentação e à inicialização local, com proteção no Git contra arquivos privados, exemplos exclusivamente sintéticos e sem alterações externas à pasta do projeto.

## PROPOSED · Escopo da TASK-001

Refinar o recorte de validação pessoal com foco em cadastro manual parcial, importação, revisão e conciliação em um cenário mensal. Priorizar um fluxo sintético de obrigação manual vinculada a uma cobrança e a um débito, usando `DOC-005` e `DOC-004` como referências e `DT-005` e `DT-008` como pontos de partida. Avaliar os campos mínimos, a cobertura mensal e a resolução de correspondências ambíguas.

Entregar uma proposta de primeira cobertura de tipos e formatos, critérios de aceite com casos sintéticos e uma lista de decisões de domínio para aprovação. O recorte permite investigar o risco de duplicar eventos representados em arquivos distintos ou incorporar valores coletivos a indicadores pessoais. A tarefa proposta é documental e aguarda autorização. [BL-001](../BACKLOG.md) · [Questões abertas](../../discovery/OPEN_QUESTIONS.md)
