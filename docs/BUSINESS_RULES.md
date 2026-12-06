# Regras de Negócio

## 1. Multi-tenancy
Cada tenant representa uma empresa, grupo ou unidade operacional distinta. Usuários, dados e acessos devem estar vinculados ao tenant correto.

## 2. Autorização
Acesso a módulos e ações deve ser controlado por perfil, permissão e política. Usuários não podem agir fora do tenant ao qual pertencem.

## 3. Tickets e atendimento
Tickets do HelpDesk devem possuir prioridade, status, responsável e prazo de atendimento. SLA e escalamento devem ser respeitados.

## 4. Ordens de serviço
Ordens de serviço devem estar vinculadas a um cliente, responsável técnico, status de execução e histórico de atualizações.

## 5. Comercial e financeiro
Contratos, cobranças e faturamentos devem estar sincronizados com a situação do cliente e com a execução dos serviços.

## 6. Auditoria
Operações críticas devem registrar quem alterou o dado, quando e por quê.

## 7. Notificações
Alertas e notificações devem seguir regras de prioridade, canal e destinatário.

## 8. Relatórios
Relatórios e dashboards devem refletir dados atualizados do tenant e respeitar regras de visualização por perfil.
