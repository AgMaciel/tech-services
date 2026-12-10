🎨 1. Cartela de Padronização de Cores e Componentes (Design System)
O sistema de design foi criado e registrado na tela do projeto com os seguintes padrões:

Identidade & Cores Primárias de Engenharia:
Navy Tecnológico (#0F172A): Fundo de destaque, títulos executivos e autoridade de marca.
Cobalto / Azul Elétrico (#2563EB / #3B82F6): Ações principais (CTAs), botões de abertura de chamado, estados de foco e links.
Superfícies & Contraste Frio (#F8FAFC / #FFFFFF / bordas #E2E8F0): Alta legibilidade técnica e separação de módulos.
Cores Semânticas de SLAs e Status Operacional:
🟢 Verde Esmeralda (#10B981): Ambientes saudáveis, SLAs 100% cumpridos, deploys com sucesso e Uptime 99.98%.
🟡 Âmbar Operacional (#F59E0B): Demandas em análise, aguardando validação do cliente ou itens de severidade moderada (P3/P4).
🔴 Vermelho Coral (#EF4444): Severidade P1 Crítica / Bloqueante, acionamento de plantão on-call e alertas de expiração iminente.
🟣 Roxo / Índigo (#6366F1): Releases de código, controle de versão (v2.4.0) e pipelines de CI/CD.
Componentes Padronizados:
Ticket Status Cards: Cards com tag de severidade (P1 Crítico, P2 Alto, P3 Normal), temporizadores regressivos de SLA e atribuição ao engenheiro responsável.
Filtros Modulares: Chips de seleção rápida mapeados exatamente para a árvore de módulos do sistema (Tenant, Security, CRM, Financial, etc.).
Formulários de Triagem Técnica: Controles segmentados para tipo de demanda (Bug, Manutenção, Evolutiva, Nova Feature), seletor de ambiente (Prod, Staging, Dev) e zona de upload para logs/payloads.
Métricas de Governança: Indicadores de Uptime, MTTA (<15m), MTTR (<4h) e progresso de consumo de franquia do banco de horas de desenvolvimento.
📱 2. Telas Desenvolvidas na Área do Cliente
Início & Gestão de Projetos (customer_dashboard):

Visão executiva da squad dedicada e contrato ativo de manutenção.
Cards de métricas operacionais imediatas (Chamados abertos, MTTR, versão da release atual e horas consumidas).
Pilares de atuação da TechServices: Concepção & Arquitetura, Execução & Dev e Sustentação Contínua.
Histórico recente com chamados críticos em análise e contato com a squad alocada.
Central de Chamados HelpDesk (customer_helpdesk):

Interface de alta produtividade para visualização rápida de tickets em andamento.
Filtros inteligentes por status e por módulo do sistema corporativo.
Cartões com badges de SLA regressivo em tempo real, status de deploy e responsáveis técnicos designados.
Abertura de Chamado Técnico com Triagem Inteligente (customer_new_ticket):

Garantia contratual de SLA no topo com tempos de resposta acordados.
Formulário técnico otimizado com seleção de tipo de demanda, severidade com critérios claros (SMS/WhatsApp para P1), endpoint afetado e anexação de logs/evidências.
Botão de ação prioritária com notificação instantânea nos canais de comunicação da squad.
Métricas, SLAs & Saúde do Sistema (customer_slas):

Dashboard de governança técnica para acompanhamento de qualidade e confiabilidade.
Telemetria de Uptime contínuo (99.98%), cumprimento de SLA por nível de criticidade e distribuição de demandas por módulo.
Controle do banco de horas mensal e histórico de manutenções preventivas (backups, patches e análises SAST/DAST).

## Painel operacional

A rota inicial apresenta o painel administrativo com indicadores, chamados por dia,
atividade recente, ordens de serviço e agenda técnica, conforme os modelos em
`Skills/ui-ux-architect/Documents`. Os dados atuais são demonstrativos e são
fornecidos pelo controller, sem consultas ou regras de negócio nas views.

O layout usa componentes Blade para métricas e status, CSS com tokens centralizados
e navegação responsiva. A busca filtra ordens e atividades demonstrativas; a
exportação CSV inclui as ordens exibidas. Os demais módulos e ações dependem de
rotas, autorização, policies e dados reais antes de serem habilitados.

## Primeiro recorte do HelpDesk

O primeiro fluxo implementado cobre cadastro de empresa e usuário, autenticação
por sessão, abertura, listagem filtrável e consulta de chamados. Cada chamado
fica vinculado ao tenant e ao usuário solicitante; as consultas e policies
impedem acesso a chamados de outra empresa. A triagem registra tipo, severidade,
módulo, ambiente, endpoint opcional e descrição.

Prazos de SLA, notificações externas, anexos, atribuição de técnicos e transições
de status dependem de regras contratuais e operacionais ainda não especificadas.
Por isso, não são simulados nem calculados neste primeiro recorte.
