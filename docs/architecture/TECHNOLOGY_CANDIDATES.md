# Tecnologias candidatas

## Diretrizes e candidatos

A aprovação das tecnologias de fundação aplica-se ao recorte inicial. [ADR-001](adr/ADR-001.md) · [ADR-002](adr/ADR-002.md)

| ID | Tecnologia ou decisão | Estado | Aspectos a avaliar |
| --- | --- | --- | --- |
| `TECH-001` | Laravel 13 e PHP 8.5 | `CONFIRMED` | Verificar patches e dependências no ambiente-alvo. |
| `TECH-002` | Inertia.js 3 | `CONFIRMED` | Verificar integração e build com o starter kit Vue. |
| `TECH-003` | Vue.js 3 | `CONFIRMED` | Integração com Inertia.js e manutenção dos componentes. |
| `TECH-004` | TypeScript | `CONFIRMED` | Tipagem de formulários e verificação de tipos no build. |
| `TECH-005` | Tailwind CSS | `CONFIRMED` | Consistência visual, responsividade e manutenção do design system. |
| `TECH-006` | shadcn-vue | `CONFIRMED` | Acessibilidade dos componentes e esforço de manutenção pelo projeto. |
| `TECH-007` | Apache ECharts | `PROPOSED` | Visualizações financeiras, acessibilidade e apresentação em telas pequenas. |
| `TECH-008` | PostgreSQL 18 | `CONFIRMED` | Verificar a versão do servidor e o isolamento do banco de testes. |
| `TECH-009` | Redis | `PROPOSED` | Necessidade e custo operacional para filas, coordenação ou cache. |
| `TECH-010` | Laravel Horizon | `PROPOSED` | Monitoramento de filas, dependências e visibilidade de falhas e tentativas. |
| `TECH-011` | Laravel Fortify | `CONFIRMED` | Configurar autenticação por sessão e verificar autorização por recurso no Laravel. |
| `TECH-012` | Docker Compose para o banco em desenvolvimento | `CONFIRMED` | Verificar acesso ao daemon e isolamento do serviço do FinSight. |
| `TECH-013` | GitHub Actions | `PROPOSED` | Execução de verificações futuras, gestão de segredos e requisitos de hospedagem do código. |
| `TECH-014` | PHPUnit 12.5 | `CONFIRMED` | Verificar execução com os runtimes-alvo e PostgreSQL dedicado nos testes de integração. |
| `TECH-015` | Playwright | `PROPOSED` | Cobertura de jornadas de upload, revisão e conciliação. |
| `TECH-016` | Armazenamento compatível com S3 | `PROPOSED` | Privacidade, autorização de acesso, criptografia, retenção, exclusão e custo. |

## OPEN · Escolhas a validar

A revisão do starter kit, os patches e a compatibilidade prática dos runtimes, dependências e build ainda precisam ser verificados. Fila, armazenamento, ferramentas posteriores de execução e fornecedores de IA seguem em avaliação. [Q-015](../discovery/OPEN_QUESTIONS.md) · [TASK-002](../planning/tasks/TASK-002.md) · [Registro de ADRs](adr/README.md)
