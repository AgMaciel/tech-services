# Arquitetura Completa do Sistema Tech Services

## 1. Visão geral

O Tech Services é uma plataforma SaaS corporativa multi-tenant para gestão de contratos, clientes, serviços tecnológicos, suporte, operações, finanças e relatórios. A implementação-base usa Laravel 12, Blade, Vite, PHP 8.2+ e um banco relacional. SQLite permanece como banco de desenvolvimento; PostgreSQL/Supabase será integrado após a conclusão dos processos dos módulos.

A solução adota arquitetura modular em um único deploy, com separação por domínio de negócio e limites preparados para extração futura em serviços independentes. O tenant é a fronteira principal de isolamento dos dados e das permissões.

### Estilos arquiteturais

- Aplicação modular monolítica;
- Multi-tenancy compartilhado com isolamento lógico por `tenant_id`;
- MVC aprimorado com Requests, Policies, Services e Jobs;
- Server-rendered UI com Blade e assets construídos pelo Vite;
- API REST versionada para integrações futuras;
- Processamento assíncrono por filas para eventos e integrações;
- Schema evolutivo por migrations;
- Arquitetura orientada a módulos, mas com infraestrutura Laravel centralizada.

## 2. Objetivos arquiteturais

- Proteger dados de cada empresa sem autorização ou consulta indevida;
- Permitir evolução independente dos módulos sem acoplamento excessivo;
- Reduzir perda de consistência em tickets, ordens de serviço, contratos e cobranças;
- Registrar rastreabilidade de ações críticas;
- Suportar SLAs, notificações e integrações externas;
- Manter a interface rápida, acessível e responsiva;
- Permitir observabilidade, backup e recuperação;
- Preparar crescimento horizontal da aplicação e dos workers.

## 3. Visão lógica

```mermaid
flowchart LR
    U[Usuário da empresa] --> W[Web / Blade]
    I[Integração externa] --> A[API REST /api/v1]

    W --> M[Middleware: sessão, tenant, autorização]
    A --> M

    M --> C[Controllers / API Controllers]
    C --> R[Form Requests]
    C --> P[Policies]
    C --> S[Services / Casos de Uso]

    S --> D[Models / Repositórios]
    S --> J[Jobs / Eventos]
    D --> DB[(Banco relacional)]
    J --> Q[(Fila)]
    J --> N[Notificações / E-mail / Webhooks]

    S --> OBS[Logs / Métricas / Auditoria]
```

## 4. Estrutura do projeto

```text
app/
  Http/
    Controllers/          Entradas HTTP por domínio
    Middleware/           Sessão, tenant e controles transversais
    Requests/             Validação e normalização da entrada
  Models/                 Entidades persistidas compartilhadas
  Modules/                Limites de domínio por módulo
  Policies/               Autorização e relacionamento com entidades
  Services/               Orquestração e integrações
  Jobs/                   Processamento assíncrono
  Providers/              Registro de políticas e serviços
resources/
  views/                  Interface Blade
  css/                    Estilos e design tokens
  js/                     Interações e entrada do Vite
routes/
  web.php                 Interface autenticada
  api.php                 Health check e API REST futura
database/
  migrations/             Evolução do banco
  factories/              Dados de teste
  seeders/                Dados iniciais
tests/
  Feature/                Contratos HTTP e acesso cross-tenant
  Unit/                   Regras isoladas
docs/                     Arquitetura, dados, segurança e operação
```

## 5. Camadas e responsabilidades

### Apresentação

- Blade renderiza páginas, formulários e componentes;
- Controllers recebem ações HTTP e devolvem respostas;
- Form Requests validam formato e regras de entrada;
- Vite compila CSS e JavaScript;
- Nenhuma consulta ao banco deve ser feita diretamente pelas views.

### Aplicação

- Services coordenam casos de uso que envolvem vários modelos;
- Policies decidem se uma ação é autorizada;
- Jobs executam notificações, relatórios e integrações fora da requisição;
- Eventos desacoplam consequências importantes das ações originais.

### Domínio

- Models representam entidades persistentes e seus relacionamentos;
- Regras invariantes vivem em Services, Models ou módulos dedicados;
- Constantes de status, severidade e tipos devem ser centralizadas;
- Regras contratuais de SLA não podem depender da interface.

### Infraestrutura

- Laravel e Eloquent realizam persistência;
- Banco relacional fornece integridade referencial;
- Cache e fila usam drivers configuráveis por ambiente;
- Notificações e provedores externos ficam atrás de integrações desacopladas;
- Logs e métricas são enviados a um backend central quando habilitados.

## 6. Módulos de negócio

| Módulo | Responsabilidade | Entidades principais | Integrações previstas |
|---|---|---|---|
| Tenant | Organizações, unidades, configurações e plano | tenant, unidade, contrato de utilização | Provisionamento, cobranças base |
| Security | Identidade, perfis, permissões, sessão e auditoria | user, role, permission, sessão, audit_log | MFA, SSO/OIDC, diretórios corporativos |
| CRM | Clientes, contatos, oportunidades e histórico | customer, contact, lead, opportunity | E-mail, calendário, WhatsApp |
| Services | Catálogo e execução de serviços | service, service_order, checklist, service_history | Estoque, fornecedores, documentos |
| HelpDesk | Chamados, triagem, atendimento e escalamento | ticket, ticket_comment, attachment, sla, assignment | E-mail, plantão, chat, API de clientes |
| Operations | Escalas, técnicos, tarefas e agenda | technician, schedule, allocation, route, task | Mapas, calendário, presença |
| Commercial | Propostas, contratos e renovações | proposal, contract, price_book, renewal | CRM, assinatura digital |
| Financial | Contas, faturamento e conciliação | invoice, payment, receivable, payable | PSP, bancos, gateways fiscais |
| Notifications | Templates, preferências e entrega | notification, template, delivery | E-mail, SMS, push, WhatsApp |
| Reports | Indicadores, dashboards e exportações | report, metric_snapshot, export | BI, CSV, armazenamento de arquivos |

Os módulos podem depender de interfaces públicas de outros módulos, mas não devem acessar Models ou tabelas internas diretamente sem uma fronteira definida.

## 7. Modelo multi-tenant

Cada usuário pertence a um único tenant. Toda entidade sensível é vinculada a `tenant_id`, e o acesso deve ser validado em duas camadas:

1. consulta base filtrada por `tenant_id`;
2. policy ou autorização por perfil/permissão.

```mermaid
erDiagram
    TENANT ||--o{ USER : possui
    TENANT ||--o{ TICKET : possui
    USER ||--o{ TICKET : cria

    TENANT {
        bigint id PK
        string name
        timestamps timestamps
    }
    USER {
        bigint id PK
        bigint tenant_id FK
        string name
        string email
        string password
    }
    TICKET {
        bigint id PK
        bigint tenant_id FK
        bigint created_by FK
        string subject
        string type
        string severity
        string module
        string environment
        string endpoint
        text description
        string status
        timestamps timestamps
    }
```

Regras obrigatórias:

- nunca confiar apenas na ocultação de botões;
- executar checks server-side em controllers e policies;
- incluir `tenant_id` em índices compostos usados por consultas frequentes;
- impedir chave única global de e-mail se a identidade puder repetir entre tenants;
- incluir tenant no contexto de logs sem registrar dados secretos;
- negar recursos inexistentes ou de outro tenant da mesma forma por segurança;
- testar explicitamente tentativas de acesso cross-tenant.

## 8. Fluxo de uma operação

### Interface web

1. A rota recebe a requisição;
2. middleware resolve sessão e contexto do usuário;
3. Form Request valida entrada;
4. Controller autoriza com Gate/Policy;
5. Service ou Model aplica a regra de negócio;
6. persistência altera o banco em transação quando necessário;
7. evento ou Job agenda efeitos externos;
8. Controller redireciona ou renderiza uma resposta.

### API

1. cliente autentica via token ou sessão autorizada;
2. middleware aplica autenticação, tenant e rate limiting;
3. request valida o contrato;
4. controller delega ao caso de uso correspondente;
5. resposta usa JSON versionado e código HTTP adequado;
6. erros e logs seguem formato centralizado.

## 9. HelpDesk como fluxo vertical inicial

O recorte atual implementa cadastro de tenant e usuário, login por sessão, abertura, listagem filtrável e consulta de tickets.

### Comportamento atual

- cada ticket pertence a um tenant e a um usuário criador;
- consultas são filtradas pelo tenant da sessão;
- policy impede leitura por outro tenant;
- ticket possui tipo, severidade, módulo, ambiente, endpoint e descrição;
- status inicial é `open`;
- filtros válidos são validados antes da consulta;
- a referência visual é derivada no formato `HD-000001`.

### Evolução obrigatória

- atribuição de responsáveis e equipes;
- comentários públicos e internos;
- anexos com malware scanning;
- versões e histórico de alterações;
- SLA por severidade e horário contratual;
- timers de resposta e resolução;
- escalamento P1/P2 e protocolo on-call;
- notificação por e-mail, SMS e WhatsApp;
- auditoria de todas as transições.

## 10. Arquitetura de dados

A persistência usa tabelas relacionais e migrations versionadas. O isolamento usa `tenant_id` em todas as entidades sensíveis.

Diretrizes:

- foreign keys em relacionamentos críticos;
- índices compostos para filtros por tenant e status;
- soft delete em entidades de domínio que exigem histórico;
- campos `created_by` e `updated_by` em operações críticas;
- timestamps em UTC;
- valores monetários em inteiro ou decimal, nunca em ponto flutuante;
- registros financeiros auditáveis e imutáveis após encerramento;
- agregados analíticos calculados ou materializados, não em tempo real por padrão;
- migrations retrocompatíveis em deploy gradual.

O schema local versionado contém `tenants`, `users`, `tickets`, CRM, catálogo de serviços, ordens de serviço e seus históricos. Financeiro, notificações, relatórios e administração de segurança serão adicionados por migrations incrementais conforme os processos forem implementados. A aplicação permanece no SQLite até a conclusão dessa etapa.

## 11. Segurança

### Controles definidos

- senha com hash do Laravel;
- sessão protegida por middleware `auth`;
- rate limiting em login e registro;
- validação server-side;
- `TicketPolicy` para acesso de chamadas;
- filtro obrigatório por tenant;
- logs de aplicações e erros;
- CSRF em rotas web;
- configuração de cookies e headers por ambiente.

### Controles de evolução

- RBAC por role e permission;
- MFA para contas administrativas;
- SSO/OIDC para empresas corporativas;
- chaves separadas por ambiente;
- criptografia de campos sensíveis;
- CORS restritivo;
- CSP e headers de segurança;
- segredo externo no gerenciador de ambiente;
- auditoria assinada ou append-only;
- backup cifrado, teste de restauração e retenção definida.

## 12. Processamento assíncrono

Jobs devem ser usados para operações que não podem atrasar ou que podem falhar sem prejudicar o fluxo principal:

- envio de notificações;
- cálculo e atualização de SLA;
- escalamento de chamados;
- geração de relatórios;
- exportação de dados;
- integrações bancárias e fiscais;
- webhooks;
- limpeza e compactação de anexos.

Requisitos:

- IDs idempotentes;
- retries com backoff;
- dead-letter ou tabela de falhas;
- filas separadas por criticidade;
- timeout e limits por Job;
- eventos auditáveis;
- credenciais isoladas por integração.

## 13. Interface e experiência

A interface segue o Design System Tech Services:

- navegação lateral, topbar e breadcrumb;
- tonalidade navy/cobalto;
- estados semânticos verde, âmbar, vermelho e índigo;
- Ticket Status Card com severidade e SLA;
- SLA Indicator com tempo restante;
- Metric Cards com contexto;
- responsividade para desktop, tablet e mobile;
- WCAG 2.2 AA;
- feedback visual para sucesso, erro, vazio e carregamento.

Decisões de UX não devem alterar regras de negócio. A interface deve ser desenvolvida sobre Controllers, Requests, Policies, Models e Jobs existentes.

## 14. Observabilidade e operação

### Registros mínimos

- autenticação e logout;
- criação, alteração e encerramento de tickets;
- mudanças de contrato e status financeiro;
- atribuições e escalamentos;
- falhas de job e integração;
- bloqueios de autorização;
- acesso administrativo a dados sensíveis.

### Monitoramento

- health check: `/api/health`;
- disponibilidade HTTP;
- tempo de resposta por rota;
- erros por módulo;
- tamanho e idade da fila;
- taxa de falha de jobs;
- uso de banco;
- estado de migrations;
- segurança e integridade dos backups.

## 15. Implantação

```mermaid
flowchart LR
    DEV[Desenvolvimento] --> CI[CI: lint, build, testes]
    CI --> STG[Staging]
    STG --> PKG[Build de assets e PHP]
    PKG --> PROD[Laravel / Web]
    PKG --> WK[Workers de fila]
    PROD --> DB[(PostgreSQL)]
    WK --> DB
    PROD --> OBJ[(Arquivos / anexos)]
```

- web e workers podem escalar independentemente;
- assets podem ser publicados em CDN;
- anexos devem usar storage compatível com S3;
- banco relacional deve permanecer o sistema de registro;
- migrations são executadas em janela controlada;
- deploy deve incluir health check e rollback;
- secrets não podem ser versionados.

## 16. API REST planejada

Base: `/api/v1`.

| Recurso | Operações |
|---|---|
| tenants | CRUD administrativo |
| security | usuários, roles e permissões |
| customers | CRUD de clientes |
| services | catálogo e ordens |
| tickets | abertura, consulta e transições |
| operations | agenda, tarefas e alocações |
| commercial | propostas e contratos |
| financial | cobranças, pagamentos e conciliações |
| notifications | preferências e entregas |
| reports | indicadores e exportações |

Regras:

- autenticação por Sanctum, Bearer token ou sessão autorizada;
- respostas JSON consistentes;
- paginação em listagens;
- filtros validados;
- rate limiting;
- versionamento por URL;
- idempotência em operações de criação crítica;
- OpenAPI/Swagger gerado e publicado.

## 17. Estratégia de evolução

### Fase 1 — Fundação

- completar identidade e autorização por role/permission;
- centralizar contexto de tenant;
- ampliar migrations e factories;
- reduzir dados demonstrativos do dashboard.

### Fase 2 — Operações essenciais

- concluir as telas e transições do HelpDesk para SLA, atribuição, comentários e anexos;
- ampliar Operações e Serviços com agendamento, despacho e histórico;
- implementar notificações acionadas pelos fluxos concluídos.

### Fase 3 — Comercial e financeiro

- contratos e propostas;
- faturamento, contas a receber e pagar;
- integração bancária e fiscal.

### Fase 4 — Analytics e escala

- relatórios consolidados;
- agregações de SLAs;
- exportações assíncronas;
- cache e otimização de consultas;
- observabilidade de ponta a ponta.

### Fase 5 — Modularização opcional

Somente após estabilização dos limites de domínio:

- serviços independentes para HelpDesk, faturamento ou notificações;
- mensageria robusta;
- outboxes e sagas para consistência distribuída;
- contratos de API versionados.

## 18. Qualidade e testes

- testes de feature para fluxos web e isolamento cross-tenant;
- testes de policy para todas as ações sensíveis;
- testes unitários para regras de SLA, preços e status;
- validação de migrations em banco limpo;
- testes de concorrência em estoque, pagamentos e atribuições;
- testes de acessibilidade automatizados e revisão manual;
- lint PHP e build Vite no CI;
- cobertura orientada a risco, não a percentuais arbitrários.
