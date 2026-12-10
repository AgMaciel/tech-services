# Banco de Dados

## Visão geral
O sistema deve utilizar um modelo relacional com suporte a multi-tenancy, organização por tenant e isolamento lógico dos dados por cliente/empresa.

## Estratégia de persistência
- Database principal: Laravel / MySQL (ou outro SGBD compatível)
- O ambiente de desenvolvimento permanece em SQLite até que os processos de
  todos os módulos do menu estejam implementados e validados.
- A integração com Supabase/PostgreSQL será feita depois, em uma etapa própria,
  com migrations revisadas e `DB_SSLMODE=require`.
- Isolamento por tenant por tenant_id em tabelas sensíveis
- Migrations para evolução controlada do schema
- Seeders para carga inicial e dados de referência
- Factories para geração de dados em testes

Consulte o README para o passo a passo de configuração e verificação da conexão.

## Entidades principais

### Schema local implementado

- tenants
- users
- crm_customers, crm_contacts, crm_opportunities, crm_interactions e crm_social_profiles
- service_catalog, service_orders, service_order_items e service_order_updates
- tickets, ticket_comments, ticket_status_history e ticket_attachments

### Entidades planejadas

- roles
- permissions
- contracts
- invoices
- notifications
- reports

### Urgências contratuais pelo sino

O sino representa urgências dirigidas ao usuário associado autenticado, e não
uma caixa genérica de avisos. O gestor responsável pela manutenção do contrato
pode enviar uma urgência ao associado responsável, sempre vinculada ao contrato
e a um chamado do HelpDesk.

Cada urgência deve registrar, no mínimo, o tenant, contrato, chamado, usuário
remetente, usuário destinatário, assunto/mensagem, tipo da solicitação
(aceite, pagamento, aprovação ou outra), prazo de resposta e estado. O sino
contabiliza as urgências não lidas do usuário autenticado. Ao abrir uma
urgência, o usuário acessa o chamado ou processo relacionado; o sino não executa
pagamentos, aprovações ou aceites diretamente.

Estados propostos: não lida, lida, reconhecida e concluída. A falta de resposta
não é inferida automaticamente quando o prazo vence: o gestor deve marcá-la
explicitamente. Essa ocorrência deve ser registrada no histórico do contrato e
do chamado, com responsável, data/hora e justificativa.

Após marcar a não resposta, o gestor pode prorrogar o prazo. A prorrogação deve
registrar o prazo anterior, o novo prazo, o gestor e a data/hora, manter o
vínculo com o contrato e o chamado e voltar a notificar o associado.

O modelo futuro deve permitir consultar o histórico de envios, leitura,
reconhecimento, conclusão, não resposta e prorrogações. O acesso deve ser
restrito ao tenant, ao gestor autorizado do contrato, ao destinatário e a quem
já tenha permissão para visualizar o chamado. O destinatário é um usuário
autenticado do tenant vinculado ao contrato, não apenas um contato CRM sem
acesso ao sistema.

Essas regras são uma especificação; contratos, permissões e urgências ainda
precisam ser implementados no SQLite e testados antes da integração futura com
o Supabase.

## Integração futura com o Supabase

Não execute `scripts\migrate-supabase.ps1` nesta fase. Primeiro serão concluídos
e testados os processos de Operações, Serviços, Financeiro, Notificações,
Relatórios e Segurança no SQLite local. Depois, as migrations acumuladas serão
revisadas e aplicadas ao Supabase como uma etapa explícita, com backup e
verificação do estado do banco.

## Considerações técnicas
- Índices em chaves de relacionamento e filtros frequentes
- Auditoria por created_at, updated_at e created_by/updated_by
- Soft deletes em tabelas de domínio quando necessário
- Chaves estrangeiras com integridade referencial

## Convenções
- Nomes em snake_case
- Tabelas no plural
- Métodos de relacionamento em modelos
- Controle de acesso por tenant e perfil de usuário
