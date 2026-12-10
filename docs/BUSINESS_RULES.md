# Regras de Negócio

## 1. Multi-tenancy
Cada tenant representa uma empresa, grupo ou unidade operacional distinta. Usuários, dados e acessos devem estar vinculados ao tenant correto.

## 2. Autorização
Acesso a módulos e ações deve ser controlado por perfil, permissão e política. Usuários não podem agir fora do tenant ao qual pertencem.

## 3. Tickets e atendimento
Tickets do HelpDesk devem possuir prioridade, status, responsável e prazo de atendimento. SLA e escalamento devem ser respeitados.

## 4. Serviços e operações
O catálogo e as ordens de serviço pertencem ao tenant. O catálogo inclui serviços de infraestrutura de TI, redes, cabeamento estruturado e patch panels, telefonia, computadores, servidores, instalações elétricas para TI e suporte técnico. Cada empresa define seus próprios preços e durações.

Uma ordem deve estar vinculada a um cliente e pode ter um serviço do catálogo, técnico responsável, agenda, prazo, prioridade, custos estimados e histórico. A fila de Operações é a mesma fila de ordens criadas em Serviços. O fluxo inicia em agendada, pode avançar para andamento, espera de peça/cliente, conclusão ou cancelamento; estados terminais não podem ser reabertos sem novo processo.

## 5. Relacionamento e comercial
Clientes, contatos, interações e oportunidades são isolados por tenant. O pipeline comercial segue as etapas de qualificação, proposta, negociação e encerramento como ganha ou perdida. Toda oportunidade pertence a um cliente; a perda exige o registro do motivo.

## 6. Financeiro
Contratos, cobranças e faturamentos devem estar sincronizados com a situação do cliente e com a execução dos serviços.

## 7. Auditoria
Operações críticas devem registrar quem alterou o dado, quando e por quê.

## 8. Notificações
Alertas e notificações devem seguir regras de prioridade, canal e destinatário.

## 9. Relatórios
Relatórios e dashboards devem refletir dados atualizados do tenant e respeitar regras de visualização por perfil.
