# API

## Convenção
A API deve seguir padrões REST com versionamento e respostas padronizadas.

## Estrutura
- /api/v1/... para endpoints da aplicação
- Autenticação via JWT, Sanctum ou equivalente
- Respostas em JSON
- Paginação em listagens
- Códigos de erro consistentes

## Módulos
- /api/v1/tenants
- /api/v1/security
- /api/v1/customers
- /api/v1/services
- /api/v1/tickets
- /api/v1/operations
- /api/v1/commercial
- /api/v1/financial
- /api/v1/notifications
- /api/v1/reports

## Padrões esperados
- GET para consulta
- POST para criação
- PUT/PATCH para atualização
- DELETE para remoção lógica quando aplicável
- Tratamento centralizado de validação e erros
