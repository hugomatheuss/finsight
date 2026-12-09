# Requisitos do produto

## CONFIRMED · Requisitos transversais

| ID | Requisito |
| --- | --- |
| `RP-001` | Oferecer uma aplicação web moderna, responsiva, intuitiva e acessível a quem tem pouca familiaridade financeira ou técnica. |
| `RP-002` | Priorizar automação e oferecer controle manual. Permitir cadastrar compromissos sem documento ou com informações parciais. |
| `RP-003` | Suportar PDFs e imagens. Tratar documentos como fontes de informação com finalidades diversas e preservar o histórico quando complementarem registros. |
| `RP-004` | Distinguir categorias e subcategorias, que representam a natureza financeira, de etiquetas definidas pelo usuário para agrupamentos personalizados. |
| `RP-005` | Permitir que o usuário indique se uma despesa é essencial, flexível, opcional ou ainda não classificada. Considerar essa preferência nas recomendações e reservar ao usuário a decisão de cancelar despesas. |
| `RP-006` | Fundamentar recomendações nas informações disponíveis e nas preferências do usuário. São vedados dados inventados, garantias de economia e ações financeiras autônomas. |
| `RP-007` | Encaminhar correspondências ambíguas para revisão do usuário. |
| `RP-008` | Validar inicialmente no uso pessoal e preservar a possibilidade de evolução comercial para SaaS. |

## PROPOSED · Funcionalidades candidatas

| ID | Funcionalidade | Comportamento a aprofundar |
| --- | --- | --- |
| `RF-001` | Autenticação | Acesso à área do usuário com autorização por recurso. |
| `RF-002` | Gestão de documentos | Upload individual ou em lote, detecção do tipo e de duplicatas, extração, normalização e validação de valores, datas e totais. Sinalizar lacunas e permitir revisão, correção, histórico, reprocessamento controlado e rastreamento da fonte. |
| `RF-003` | Contas financeiras | Gerenciar contas correntes, poupanças, carteiras, dinheiro em espécie, cartões de crédito e tipos adicionais a descobrir. |
| `RF-004` | Compromissos financeiros | Cadastro manual, assistido por documentos ou sugerido pelo sistema. Os campos exigidos variam conforme o tipo de compromisso. |
| `RF-005` | Categorias e etiquetas | Categorias e subcategorias predefinidas e personalizadas, múltiplas etiquetas por registro, filtros e análise por etiqueta. Etiquetas podem agrupar reformas, viagens e eventos. |
| `RF-006` | Importância das despesas | Registrar e revisar a classificação pessoal da despesa, inclusive quando o usuário ainda não a classificou. |
| `RF-007` | Vinculação de documentos | Vincular contratos, demonstrativos, boletos, comprovantes e screenshots a compromissos e eventos. Apresentar novas evidências e sugestões de atualização com histórico. |
| `RF-008` | Controle mensal e histórico | Registrar e consultar transações, receitas, despesas, saldos, fluxo de caixa, gastos por categoria, recorrências, encargos, compras parceladas e comprometimento da renda. Comparar períodos com cobertura conhecida. |
| `RF-009` | Conciliação financeira | Identificar pares ou conjuntos de evidências de um mesmo evento, reconhecer transferências internas e estornos e encaminhar ambiguidades à revisão. |
| `RF-010` | Obrigações | Acompanhar vencimentos, pendências e pagamentos. Identificar obrigações previstas e realizadas e manter as evidências associadas. |
| `RF-011` | Planejamento | Calendário, parcelamentos, projeções, encerramento de compromissos e liberação projetada de renda, recorrências, metas, simulações e orçamentos por categoria ou etiqueta. |
| `RF-012` | Recomendações financeiras por IA | Auxiliar na classificação de transações, identificação de padrões, recorrências, mudanças de comportamento, encargos e possíveis gastos evitáveis. Explicar indicadores e propor reduções ou planos de economia com base nos dados disponíveis. |
| `RF-013` | Assistente conversacional | Evolução futura da interação com indicadores e recomendações. |

`RF-004` cobre, entre outros exemplos, financiamentos, empréstimos, aluguel, condomínio, internet, energia, academia, assinaturas, compras parceladas, despesas pontuais e receitas recorrentes ou eventuais. Campos conceituais candidatos incluem nome, descrição, tipo, categoria, subcategoria, valor, vencimento, recorrência, total e remanescente de parcelas, forma de pagamento, conta relacionada, importância, etiquetas, observações, documentos, situação e histórico. Os campos mínimos por tipo estão em aberto. [Modelo conceitual](../domain/DOMAIN_MODEL.md) · [Questões abertas](../discovery/OPEN_QUESTIONS.md)

## OPEN · Validação do produto

A seleção das funcionalidades do MVP, os indicadores de sucesso e os critérios de aceite funcionais serão definidos em tarefa posterior. [Escopo preliminar do MVP](MVP_SCOPE.md) · [Questões abertas](../discovery/OPEN_QUESTIONS.md)
