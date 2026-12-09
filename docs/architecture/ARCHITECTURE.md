# Arquitetura preliminar

## CONFIRMED · Diretrizes e restrições

Laravel é o framework principal do backend. A integração com o frontend deve aproveitar seu ecossistema. A aplicação será web, responsiva, com suporte a PDF e imagens e integração desacoplada com fornecedores de IA. O desenvolvimento será incremental, orientado por documentação, tarefas e testes.

A base aprovada combina Laravel 13, PHP 8.5, Node.js 24 LTS e o starter kit Vue com Inertia e Fortify. A persistência usa PostgreSQL 18, com Docker Compose no desenvolvimento e banco dedicado para os testes de integração com PHPUnit. [ADR-001](adr/ADR-001.md) · [ADR-002](adr/ADR-002.md)

Microsserviços, serviços Python, Kubernetes e infraestrutura distribuída exigem necessidade demonstrada e aprovação prévia. A infraestrutura distribuída está fora do recorte inicial do MVP. [Escopo preliminar do MVP](../product/MVP_SCOPE.md)

## CONFIRMED · Monólito modular

A aplicação mantém fronteiras internas para organização financeira, documentos, cálculos, conciliação e recomendações. O ensaio sintético usa fila de banco para processamento assíncrono e armazenamento privado local. A interface acompanha o estado da execução e oferece revisão. A integração de IA terá uma fronteira que permita avaliar alternativas de fornecedor. [ADR-003](adr/ADR-003.md)

```mermaid
flowchart LR
    UI["Interface web"] --> Finance["Organização financeira"]
    UI --> Intake["Recepção de documentos"]
    Intake --> Processing["Processamento assíncrono"]
    Processing --> Review["Validação e revisão"]
    Review --> Finance
    Finance --> Reconciliation["Conciliação"]
    Reconciliation --> Engine["Financial Engine"]
    Engine --> UI
    Engine --> Advisor["AI Advisor"]
    Advisor --> UI
    Processing --> Integration["Integração desacoplada de IA"]
    Advisor --> Integration
```

- Recepção e processamento preservam a origem do documento, o histórico das execuções e a revisão dos dados extraídos.
- Organização financeira e conciliação tratam registros manuais, movimentos e vínculos confirmados. Reexecuções devem preservar histórico e evitar duplicação conforme as regras candidatas.
- O Financial Engine aplica validações, indicadores e projeções determinísticos. O AI Advisor interpreta seus resultados e o contexto autorizado do usuário.
- Autorização por recurso e tratamento de dados privados se aplicam ao acesso na interface, ao processamento em segundo plano e às integrações.

[Estratégia de IA](../ai/AI_STRATEGY.md) · [Regras financeiras](../domain/FINANCIAL_RULES.md) · [Requisitos de segurança](../security/SECURITY_REQUIREMENTS.md)

## OPEN · Decisões arquiteturais futuras

Validar o build e os testes com processamento documental. Antes de usar dados reais, detalhar recuperação de falhas, retenção e proteção de originais e derivados. [Tecnologias candidatas](TECHNOLOGY_CANDIDATES.md) · [TASK-004](../planning/tasks/TASK-004.md)
