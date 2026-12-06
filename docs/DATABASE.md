# Banco de Dados

## Visão geral
O sistema deve utilizar um modelo relacional com suporte a multi-tenancy, organização por tenant e isolamento lógico dos dados por cliente/empresa.

## Estratégia de persistência
- Database principal: Laravel / MySQL (ou outro SGBD compatível)
- Isolamento por tenant por tenant_id em tabelas sensíveis
- Migrations para evolução controlada do schema
- Seeders para carga inicial e dados de referência
- Factories para geração de dados em testes

## Entidades principais
- tenants
- users
- roles
- permissions
- customers
- service_orders
- tickets
- contracts
- invoices
- notifications
- reports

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
