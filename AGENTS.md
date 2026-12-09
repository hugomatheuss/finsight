# Instruções para agentes

- Antes de iniciar uma tarefa, leia o índice, o status atual e a descrição da tarefa. Consulte também as decisões e os documentos afetados. [Índice](docs/INDEX.md) · [Status](docs/planning/PROJECT_STATUS.md)
- Trabalhe apenas dentro de `finsight/` e no escopo autorizado. Preserve os demais projetos. Implemente apenas funcionalidades solicitadas e encerre ao concluir a tarefa atual. Aguarde autorização para iniciar a seguinte.
- Preserve os requisitos e as decisões aprovadas. Classifique propostas e questões conforme a governança do índice. Alterações arquiteturais relevantes exigem aprovação explícita do responsável e registro em ADR. [Registro de ADRs](docs/architecture/adr/README.md)
- Trabalhe em incrementos verificáveis. Em implementações futuras, inclua testes proporcionais ao comportamento alterado e às regras financeiras aplicáveis. Use exclusivamente dados sintéticos em testes e exemplos.
- É proibido incluir dados financeiros ou pessoais reais em fixtures, logs ou no repositório. É proibido armazenar segredos no Git. Use caminhos privados e ignorados para materiais temporários autorizados e revise o conteúdo antes de adicioná-lo ao Git.
- Registre dúvidas, hipóteses e bloqueios na tarefa e, quando persistentes, no documento de questões abertas. Atualize a documentação afetada no mesmo incremento. [Questões abertas](docs/discovery/OPEN_QUESTIONS.md)
- Mantenha rastreabilidade entre requisitos, regras, tarefas, implementação e testes. Referencie os identificadores existentes, como `RF-*`, `RN-*`, `SEC-*` e `TASK-*`, onde houver uma relação verificável.
- Na entrega, apresente as verificações efetivamente executadas, seus resultados e o que ficou pendente.
