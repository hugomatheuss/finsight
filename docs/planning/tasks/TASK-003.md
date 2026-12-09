# TASK-003 · Fundação técnica e cadastro manual inicial

## Escopo

Preparar a base web e o banco de desenvolvimento e testes aprovados. Implementar o cenário `AC-001` da `TASK-001`, em que um usuário cadastra, consulta e edita uma obrigação de despesa com dados parciais. Aplicar isolamento entre usuários (`SEC-001`) e usar dados sintéticos nos testes (`SEC-010`). [TASK-001](TASK-001.md) · [ADR-001](../../architecture/adr/ADR-001.md) · [ADR-002](../../architecture/adr/ADR-002.md)

## Entrega

| Requisito | Implementação | Verificação prevista |
| --- | --- | --- |
| `AC-001`, `RF-004`, `RN-019`, `RN-030` | Cadastro manual de compromisso de despesa e ocorrência por competência. Nome e mês exigidos, valor e vencimento opcionais. A consulta diferencia ausência de valor e zero explícito. | Criar um registro parcial e depois complementá-lo. Verificar persistência, edição e exibição das lacunas. |
| `RF-001`, `SEC-001` | Rotas do fluxo protegidas por autenticação e verificação de e-mail do kit. A consulta é filtrada pelo usuário e a edição é autorizada por política de propriedade. | Acessar com dois usuários sintéticos. Verificar listagem, rejeição de edição por terceiro e redirecionamento de visitante. |
| `RN-024`, `RN-025` | Conversão de valores BRL em centavos inteiros no servidor. O formulário de despesa aceita valores não negativos, com até duas casas decimais. | Verificar valores exatos, zero, campos vazios e entradas inválidas. |
| `ADR-001`, `ADR-002` | Referências de runtimes, importador da revisão do starter kit, configuração de PostgreSQL 18 e banco de testes separado com papel próprio. | Importar o kit, instalar dependências, confirmar versões, executar o build do frontend e os testes PHPUnit na stack aprovada. |

O fluxo implementado é de despesa em BRL. Cada cadastro cria o compromisso e a ocorrência em uma transação de banco. O vínculo com conta ou documento e os indicadores mensais pertencem às etapas posteriores. [Escopo do MVP](../../product/MVP_SCOPE.md)

## Estado da execução

O código do cadastro manual, as migrations e os testes estão preparados. O responsável importou o starter kit oficial pelo terminal da máquina, e os arquivos foram conferidos no repositório. Foram gerados os ambientes locais de desenvolvimento e teste com chaves e credenciais separadas em arquivos ignorados pelo Git. A execução relatada no terminal da máquina confirmou a imagem do runtime com PHP 8.5.13, Node.js 24.23.0 e `pdo_pgsql` habilitado.

A execução no terminal da máquina iniciou o banco, instalou as dependências e completou as migrations e o build. A primeira execução registrou 36 testes aprovados e 21 falhas. Os cinco testes de cadastro manual passaram, inclusive o teste de isolamento entre usuários. As falhas do kit apontaram para a ausência de `skipUnlessFortifyHas()` em `tests/TestCase.php`. O método original foi restaurado e a proteção do banco de testes foi preservada. Em 9 de dezembro de 2026, o responsável confirmou o sucesso da nova execução da suíte no terminal da máquina. [Status do projeto](../PROJECT_STATUS.md)

## Configuração local

Use PHP 8.5 com `pdo_pgsql`, Composer, Node.js 24, npm, Git e Docker Compose com acesso ao daemon. O importador incorpora os arquivos oficiais da revisão `12c8185609b10802b96d740dc5c4fcac0d66ade3` e preserva os arquivos específicos do FinSight. [Revisão do starter kit Vue](https://github.com/laravel/vue-starter-kit/tree/12c8185609b10802b96d740dc5c4fcac0d66ade3)

1. Em um checkout sem o kit, importe-o com `bash scripts/import-starter-kit.sh`. A presença de `artisan`, `composer.json` e `package.json` indica uma importação já existente.
2. Se os ambientes locais ainda estiverem ausentes, copie `.env.example` para `.env` e `.env.testing.example` para `.env.testing`. Preencha em `.env` senhas locais distintas em `DB_PASSWORD`, `FINSIGHT_POSTGRES_ADMIN_PASSWORD` e `FINSIGHT_POSTGRES_TEST_PASSWORD`. Em `.env.testing`, informe somente a senha do papel de teste em `DB_PASSWORD`.
3. Instale as dependências PHP com `composer install --no-interaction --no-scripts` e execute `php artisan package:discover`. Gere as chaves com `php artisan key:generate` e `php artisan key:generate --env=testing` somente para ambientes cujo `APP_KEY` esteja vazio.
4. Inicie o banco local com `docker compose up -d --wait postgres` e execute `php artisan migrate`. O volume inicial cria as bases `finsight_dev` e `finsight_test`. As senhas informadas na primeira inicialização são as utilizadas pelos papéis.
5. Instale as dependências frontend com `npm ci --ignore-scripts` quando já houver `package-lock.json`. Para gerar o primeiro lock, use `npm install --ignore-scripts`. Execute `npm run build` e `php artisan test`.
6. Inicie a aplicação local com `php artisan serve --host=127.0.0.1`. Use usuários sintéticos para validar o cadastro e o login. O ambiente local registra a mensagem de verificação de e-mail no log.

### Runtimes isolados com Docker

Em uma máquina com Docker acessível, o arquivo adicional `compose.runtime.yaml` executa PHP 8.5, Composer e Node.js 24 no contêiner de desenvolvimento do FinSight. Ele monta o diretório do projeto, usa o PostgreSQL na rede do Compose e mantém o servidor web acessível pelo endereço local. Os comandos abaixo usam o usuário do terminal para que os arquivos gerados tenham a mesma propriedade do checkout. [Imagem PHP](https://hub.docker.com/_/php) · [Imagem Node.js](https://hub.docker.com/_/node) · [Imagem Composer](https://hub.docker.com/_/composer)

```bash
export FINSIGHT_UID="$(id -u)" FINSIGHT_GID="$(id -g)"
docker compose -f compose.yaml -f compose.runtime.yaml run --build --rm --no-deps runtime \
  sh -c 'php -v && node -v && php --ri pdo_pgsql'
```

Depois de verificar as versões no contêiner, estabeleça a conexão com o banco local e execute o build e os testes:

```bash
docker compose -f compose.yaml -f compose.runtime.yaml up -d --wait postgres
docker compose -f compose.yaml -f compose.runtime.yaml run --rm runtime sh -ec '
  composer install --no-interaction --no-scripts
  php artisan package:discover
  php artisan migrate
  if [ -f package-lock.json ]; then
    npm ci --ignore-scripts
  else
    npm install --ignore-scripts
  fi
  npm run build
  php artisan test
'
```

Para servir a aplicação em `http://127.0.0.1:8000`, execute `docker compose -f compose.yaml -f compose.runtime.yaml run --rm --service-ports runtime`. O comando padrão do contêiner inclui `--no-reload` para que o servidor PHP herde o host e a porta do PostgreSQL definidos pelo Compose.

## Verificações executadas

- Sintaxe dos 12 arquivos PHP da entrega, dos scripts Bash e do bloco TypeScript da página verificada. XML do PHPUnit lido com sucesso. A verificação do TypeScript usou o compilador em cache, separadamente do build Vue.
- Conversão da classe `BrlAmount` verificada diretamente em 13 casos, incluindo zero, ausência, precisão decimal e entradas inválidas.
- Configuração estática validada com `docker compose config --quiet` usando valores sintéticos. Escopo do `.gitignore` conferido para ambientes, dependências, arquivos privados e logs.
- Com um repositório sintético local, o importador foi verificado quanto a cópia, preservação de arquivos, repetição e detecção de colisões. O SQL de criação das bases e seus privilégios foi verificado em PostgreSQL 17 no modo monousuário, como diagnóstico local.
- A importação, as migrations, o build e a suíte foram executados no terminal da máquina, segundo o retorno do responsável. Os arquivos de lock e o manifesto do build foram conferidos no checkout.
- O Compose combinado com `compose.runtime.yaml` passou na validação estática e identificou os serviços `postgres` e `runtime`. A tentativa de construir e executar o runtime foi bloqueada no acesso ao daemon Docker desta sessão.

## OUT_OF_SCOPE · Fluxos posteriores

Importação de documentos financeiros, extração, conciliação, indicadores mensais, recomendações, publicação e início de outra tarefa. [Roadmap](../ROADMAP.md)
