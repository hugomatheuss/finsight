# Requisitos de segurança

## CONFIRMED · Requisitos a considerar desde a descoberta

| ID | Requisito | Risco associado |
| --- | --- | --- |
| `SEC-001` | Isolar dados entre usuários e autorizar operações por recurso, também em tarefas de processamento e exportação. | Acesso cruzado a documentos, registros ou recomendações. |
| `SEC-002` | Manter originais e derivados em armazenamento privado. | Exposição por acesso indevido, compartilhamento ou cache. |
| `SEC-003` | Exigir criptografia em trânsito e em repouso e minimizar dados pessoais, com mascaramento do que for desnecessário antes de envio externo. | Interceptação, acesso a arquivos armazenados ou envio excessivo de conteúdo pessoal. |
| `SEC-004` | Definir retenção e exclusão para originais, derivados e cópias. | Permanência de dados além do necessário ou exclusão incompleta. |
| `SEC-005` | Permitir exportação de dados com autorização e proteção adequadas. | Divulgação acidental ou acesso de terceiros à exportação. |
| `SEC-006` | Prever auditoria de operações relevantes, minimizando os dados armazenados. | Perda de rastreabilidade ou exposição indevida na própria trilha de auditoria. |
| `SEC-007` | Validar uploads, limitar tamanho e quantidade e proteger o processamento de arquivos maliciosos. | Processamento de arquivo incompatível, abuso de recursos e exposição a conteúdo malicioso. |
| `SEC-008` | Proteger os fluxos de IA contra prompt injection. | Conteúdo de origem induzir respostas indevidas, vazamento ou alteração de resultado. |
| `SEC-009` | Prevenir exposição de informações sensíveis em logs e diagnósticos, incluindo senhas de documentos e segredos do sistema. | Persistência de conteúdo financeiro em ambientes de observabilidade ou suporte. |
| `SEC-010` | Usar exclusivamente dados sintéticos em testes e fixtures. | Reutilização e divulgação de documentos pessoais fora do ambiente autorizado. |
| `SEC-011` | Considerar adequação à LGPD desde a descoberta e validar as decisões de tratamento. | Operação sem requisitos de privacidade acordados. |

## PROPOSED · Pontos futuros de verificação

- Exercitar tentativas de acesso entre usuários em registros, downloads, exportações e processos em segundo plano.
- Avaliar validação de conteúdo, tamanho, quantidade e condições de processamento com casos sintéticos, incluindo arquivo incompatível e documento protegido.
- Verificar isolamento entre instruções da aplicação e conteúdo de documentos, validação de saídas e uso dos dados autorizados.
- Conferir tratamento de erros, logs e auditoria quanto à presença de documentos, dados financeiros, senhas e respostas brutas da IA.

## OPEN · Decisões de segurança

Limites de upload, análise de arquivos, gestão de chaves e segredos, extensão da auditoria e processos de exclusão e exportação. [Q-003, Q-012, Q-013 e Q-015](../discovery/OPEN_QUESTIONS.md) · [Privacidade de dados](DATA_PRIVACY.md)
