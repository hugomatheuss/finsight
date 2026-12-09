# TASK-002 · Avaliação da base técnica

## Escopo

Detalhar `BL-002` e `Q-015` para preparar a fundação técnica. A avaliação usa o fluxo de cadastro manual, boleto e extrato da `TASK-001`. Em **8 de dezembro de 2026**, o responsável pelo projeto confirmou esse recorte e os ADRs 001 e 002 com a mensagem «aprovados», em resposta à entrega desta tarefa. [Backlog](../BACKLOG.md) · [TASK-001](TASK-001.md) · [Registro de ADRs](../../architecture/adr/README.md)

## Estado dos ADRs e verificações pendentes

| Registro | Estado | Base ou proposta | Validação pendente |
| --- | --- | --- | --- |
| `ADR-001` | `CONFIRMED` | Laravel 13 e PHP 8.5, com o starter kit oficial Vue, Inertia 3, Vue 3, TypeScript, Tailwind, shadcn-vue e Fortify. Node.js 24 LTS para o frontend. | Compatibilidade dos runtimes, build e autenticação. Revisão das funcionalidades e dependências trazidas pelo kit. [ADR-001](../../architecture/adr/ADR-001.md) |
| `ADR-002` | `CONFIRMED` | PostgreSQL 18 em Docker Compose local, com PHPUnit 12.5 e banco de testes separado. | Reprodutibilidade, isolamento de testes e cálculos monetários exatos para o ensaio em BRL. [ADR-002](../../architecture/adr/ADR-002.md) |
| `ADR-003` | `CONFIRMED` | Monólito modular com fila no banco e armazenamento privado local para o ensaio sintético, aprovado em 9 de dezembro de 2026. | Fronteiras de responsabilidade, isolamento, preservação de fontes e idempotência demonstrada em reprocessamento. [ADR-003](../../architecture/adr/ADR-003.md) |

## Evidências consultadas

Em 7 de dezembro de 2026, o ambiente local apresentou PHP CLI 8.4.1 com `pdo_pgsql` e `pdo_sqlite`, Composer 2.8.12, Node.js 22.23.2, npm 10.9.8, cliente `psql` 17.7 e Docker Compose 5.0.2. O inventário comprova as ferramentas de linha de comando encontradas. A disponibilidade de um servidor PostgreSQL, o acesso ao daemon Docker e a execução com os runtimes-alvo são pontos a verificar na fundação.

A documentação do Laravel 13 lista PHP 8.3 a 8.5 e suporte de segurança até março de 2028. O manifesto do kit oficial consultado declara Laravel 13, Inertia 3, Fortify e PHPUnit 12.5. O manifesto do frontend inclui Vite+, que deve ser avaliado junto com a revisão do kit escolhida. A linha PHP 8.5 e Node.js 24 LTS constam nos calendários de suporte, assim como PostgreSQL 18. As declarações de compatibilidade são evidência documental. A resolução de dependências e a execução do build aguardam a fundação. [Laravel 13](https://laravel.com/docs/13.x/releases) · [Suporte do PHP](https://www.php.net/supported-versions.php) · [Calendário do Node.js](https://github.com/nodejs/Release/blob/main/schedule.json) · [Suporte do PostgreSQL](https://www.postgresql.org/support/versioning/) · [Manifesto PHP do kit](https://raw.githubusercontent.com/laravel/vue-starter-kit/main/composer.json) · [Manifesto frontend do kit](https://raw.githubusercontent.com/laravel/vue-starter-kit/main/package.json)

## OPEN · Condições para a fundação

1. Aguardar autorização para iniciar a tarefa de fundação.
2. Na tarefa de fundação, selecionar a revisão do kit e os patches suportados, verificar PHP, extensões, Node.js e PostgreSQL, conferir scripts de instalação e dependências, e reproduzir o build e os testes com os respectivos arquivos de lock.
3. Verificar configuração local, login e autorização por recurso com dois usuários sintéticos. Usar banco de testes dedicado e conferir que suas operações de preparação atuam apenas no ambiente de teste. Relacionar o primeiro cenário manual a `AC-001`.

O calendário de implementação, a resolução de dependências e a forma de disponibilizar as versões-alvo no ambiente de desenvolvimento estão em aberto. [TASK-001](TASK-001.md) · [Segurança](../../security/SECURITY_REQUIREMENTS.md)

## DEFERRED · Dependências de etapas posteriores

Redis e Horizon voltam à avaliação se houver demanda de filas ou monitoramento demonstrada. Armazenamento compatível com S3 é candidato quando houver requisitos de persistência e operação além do ensaio local. Reavaliar Playwright com a primeira jornada estável de revisão, ECharts quando os indicadores demandarem gráficos e GitHub Actions quando houver hospedagem e fluxo de integração autorizados. Fornecedores de IA seguem em avaliação própria. [Tecnologias candidatas](../../architecture/TECHNOLOGY_CANDIDATES.md)

## OUT_OF_SCOPE · Execução

Instalação ou atualização de dependências, criação da aplicação, execução de containers, configuração de banco, aceitação de ADRs e início da tarefa de fundação.
