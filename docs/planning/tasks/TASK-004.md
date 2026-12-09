# TASK-004 · Documentos e revisão

## Escopo autorizado

Em 9 de dezembro de 2026, o responsável aprovou o `ADR-003` e autorizou o início desta etapa. O fluxo cobre os layouts de boleto de condomínio e extrato definidos para a primeira validação sintética. [ADR-003](../../architecture/adr/ADR-003.md) · [TASK-001](TASK-001.md)

| Rastreabilidade | Entrega |
| --- | --- |
| `RF-002`, `SEC-001`, `SEC-002`, `SEC-007`, `SEC-009` | Upload de um PDF de até 2 MB, armazenamento privado e download autorizado pelo Laravel. Fila persistida no banco com o identificador do documento e de seu proprietário. Extração local limitada a 20 páginas, com limites de tempo e saída. |
| `AC-002`, `AC-008`, `RF-007`, `RN-011`, `RN-012`, `RN-022` | Revisar o valor individual, a competência e o vencimento do boleto com referências a página e linha. Vincular à obrigação escolhida pelo usuário, registrar valores anteriores e manter os documentos anteriores acessíveis. O balancete coletivo fica fora dos dados extraídos. |
| `DOC-004`, `RN-006`, `RN-015`, `RN-028` | Revisar cobertura e linhas do extrato como evidência. Distinguir débito efetivado de agendamento e indicar linhas incompletas. |
| `AC-005`, `RN-027` | Reconhecer o reenvio do mesmo PDF pelo mesmo usuário com SHA-256. O extrato pode ter novas fontes para a mesma movimentação. A identificação de eventos entre documentos será verificada na conciliação. |
| `AC-009`, `RP-002` | Exibir estado acionável para layout fora da cobertura, PDF protegido ou sem texto. Permitir continuar no cadastro manual e tentar novamente após falha técnica. |

## Extração e revisão

O Poppler lê PDFs digitais e extrai linhas com página de origem. Os layouts sintéticos têm cabeçalhos próprios do FinSight. O parser interpreta apenas a cobrança individual no boleto e a cobertura e os débitos no extrato. O formulário do boleto permite corrigir os campos antes de aplicar a atualização. A confirmação do extrato conserva as linhas como evidência para a próxima etapa. [Mapeamento de documentos](../../discovery/DOCUMENT_FIELD_MAPPING.md)

## Executar no ambiente local

Com o PostgreSQL já iniciado, reconstrua o runtime para incluir Poppler e rode migrations, build e testes:

```bash
docker compose -f compose.yaml -f compose.runtime.yaml run --build --rm runtime sh -ec '
  composer check-platform-reqs
  php artisan migrate
  npm run build
  php artisan test
'
```

Para abrir a aplicação em `http://127.0.0.1:8000`, deixe este comando em execução:

```bash
docker compose -f compose.yaml -f compose.runtime.yaml run --rm --service-ports runtime
```

O comando padrão do runtime usa `--no-reload` para preservar no processo HTTP os valores `DB_HOST=postgres` e `DB_PORT=5432` da rede do Compose.

Para testar a importação, inicie o worker em outro terminal:

```bash
docker compose -f compose.yaml -f compose.runtime.yaml run --rm runtime \
  php artisan queue:work database --queue=documents --timeout=30 --tries=3
```

As amostras dos testes são geradas em memória. Para conferir o fluxo no navegador, gere PDFs sintéticos na pasta temporária ignorada pelo Git:

```bash
mkdir -p tmp
php -r 'require "tests/Support/SyntheticPdf.php"; file_put_contents("tmp/boleto-sintetico.pdf", Tests\Support\SyntheticPdf::bill()); file_put_contents("tmp/extrato-sintetico.pdf", Tests\Support\SyntheticPdf::statement());'
```

Na aplicação, abra **Obrigações**, selecione **Documentos** e envie a amostra. Depois do processamento, atualize o status. Para o boleto, selecione uma obrigação do mesmo usuário e confirme o vínculo.

## Estado da execução

O fluxo foi implementado. O responsável confirmou a aprovação da suíte após executar no Docker o comando de migration, build e testes. [Status do projeto](../PROJECT_STATUS.md)

## Verificações executadas

- O Poppler e o parser do projeto foram executados em cinco PDFs sintéticos reais, incluindo boleto inicial e corrigido, extrato, layout desconhecido e PDF sem texto.
- Sintaxe PHP, formatação PHP com Pint, tipos Vue e configuração do Compose foram conferidos. Os testes adicionados preveem a execução da fila de banco, deduplicação por arquivo, isolamento entre usuários e preservação do histórico.
- A suíte integrada no Docker passou segundo a confirmação do responsável. A conferência visual no navegador é executada no terminal da máquina.

## OUT_OF_SCOPE · Etapas posteriores

Consolidação de transações, deduplicação entre extratos, conciliação, indicadores mensais, OCR, layouts bancários reais, arquivos protegidos ou sem camada de texto e fornecedores de IA.
