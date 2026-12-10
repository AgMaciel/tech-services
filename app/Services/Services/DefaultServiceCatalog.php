<?php

namespace App\Services\Services;

use App\Models\ServiceCatalog;
use App\Models\Tenant;

class DefaultServiceCatalog
{
    public function seedForTenant(Tenant $tenant): void
    {
        foreach (self::services() as $service) {
            ServiceCatalog::query()->firstOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'code' => $service['code'],
                ],
                $service + [
                    'tenant_id' => $tenant->id,
                    'base_price' => null,
                    'estimated_duration_minutes' => null,
                    'is_active' => true,
                ],
            );
        }
    }

    public static function services(): array
    {
        return [
            ['code' => 'INF-001', 'category' => 'Infraestrutura de TI', 'name' => 'Levantamento e documentação de infraestrutura', 'description' => 'Inventário e documentação técnica de ativos, conexões e infraestrutura existente.'],
            ['code' => 'INF-002', 'category' => 'Infraestrutura de TI', 'name' => 'Montagem e organização de rack', 'description' => 'Montagem, identificação e organização física de equipamentos e cabos em rack.'],
            ['code' => 'INF-003', 'category' => 'Infraestrutura de TI', 'name' => 'Instalação e configuração de estação de trabalho', 'description' => 'Preparação e instalação de estação de trabalho conforme o ambiente do cliente.'],
            ['code' => 'RED-001', 'category' => 'Redes', 'name' => 'Instalação e configuração de switch', 'description' => 'Instalação e configuração de switch e portas de rede conforme o projeto aprovado.'],
            ['code' => 'RED-002', 'category' => 'Redes', 'name' => 'Configuração de VLAN e segmentação de rede', 'description' => 'Configuração documentada de redes virtuais e segmentação de tráfego.'],
            ['code' => 'RED-003', 'category' => 'Redes', 'name' => 'Configuração de firewall', 'description' => 'Instalação e configuração de firewall com regras aprovadas pelo cliente.'],
            ['code' => 'RED-004', 'category' => 'Redes', 'name' => 'Instalação e configuração de access point', 'description' => 'Instalação e configuração de ponto de acesso sem fio.'],
            ['code' => 'RED-005', 'category' => 'Redes', 'name' => 'Diagnóstico de conectividade e desempenho', 'description' => 'Investigação de falhas de conectividade, latência ou desempenho de rede.'],
            ['code' => 'RED-006', 'category' => 'Redes', 'name' => 'Configuração de VPN', 'description' => 'Configuração e teste de acesso VPN de acordo com os requisitos de segurança do cliente.'],
            ['code' => 'CAB-001', 'category' => 'Cabeamento estruturado', 'name' => 'Instalação de ponto de rede Cat6', 'description' => 'Instalação e identificação de ponto de rede cabeada Cat6.'],
            ['code' => 'CAB-002', 'category' => 'Cabeamento estruturado', 'name' => 'Certificação de ponto de rede', 'description' => 'Teste e registro dos parâmetros de desempenho do ponto de rede instalado.'],
            ['code' => 'CAB-003', 'category' => 'Cabeamento estruturado', 'name' => 'Instalação e organização de patch panel', 'description' => 'Instalação, terminação, identificação e organização de patch panel.'],
            ['code' => 'CAB-004', 'category' => 'Cabeamento estruturado', 'name' => 'Identificação e reorganização de cabeamento', 'description' => 'Rastreamento, identificação e organização de cabeamento existente.'],
            ['code' => 'CAB-005', 'category' => 'Cabeamento estruturado', 'name' => 'Instalação de fibra óptica', 'description' => 'Instalação e certificação de enlace de fibra óptica por profissional qualificado.'],
            ['code' => 'TEL-001', 'category' => 'Telefonia', 'name' => 'Instalação e configuração de telefone IP', 'description' => 'Instalação e provisionamento de telefone IP na plataforma de telefonia do cliente.'],
            ['code' => 'TEL-002', 'category' => 'Telefonia', 'name' => 'Configuração de PABX IP', 'description' => 'Configuração de ramais, grupos e rotas em PABX IP conforme autorização do cliente.'],
            ['code' => 'TEL-003', 'category' => 'Telefonia', 'name' => 'Diagnóstico de telefonia e VoIP', 'description' => 'Diagnóstico de indisponibilidade, qualidade de áudio e conectividade de telefonia IP.'],
            ['code' => 'TEL-004', 'category' => 'Telefonia', 'name' => 'Configuração de ramal e tronco SIP', 'description' => 'Configuração e teste de ramal ou tronco SIP com os dados fornecidos pelo cliente.'],
            ['code' => 'MIC-001', 'category' => 'Computadores e periféricos', 'name' => 'Manutenção preventiva de computador', 'description' => 'Inspeção, limpeza técnica e verificações preventivas por profissional qualificado.'],
            ['code' => 'MIC-002', 'category' => 'Computadores e periféricos', 'name' => 'Manutenção corretiva de computador', 'description' => 'Diagnóstico e reparo de falhas de hardware ou software em estação de trabalho.'],
            ['code' => 'MIC-003', 'category' => 'Computadores e periféricos', 'name' => 'Instalação de sistema operacional e aplicativos', 'description' => 'Instalação licenciada e configuração de sistema operacional e aplicativos autorizados.'],
            ['code' => 'MIC-004', 'category' => 'Computadores e periféricos', 'name' => 'Upgrade e substituição de componentes', 'description' => 'Substituição ou upgrade de componentes compatíveis após aprovação do cliente.'],
            ['code' => 'MIC-005', 'category' => 'Computadores e periféricos', 'name' => 'Migração de dados e perfil de usuário', 'description' => 'Migração autorizada de arquivos e configurações entre estações de trabalho.'],
            ['code' => 'MIC-006', 'category' => 'Computadores e periféricos', 'name' => 'Instalação de impressora e periféricos', 'description' => 'Instalação, configuração e teste de impressoras e periféricos de trabalho.'],
            ['code' => 'SER-001', 'category' => 'Servidores e datacenter', 'name' => 'Instalação de servidor físico', 'description' => 'Instalação e configuração inicial de servidor físico no ambiente do cliente.'],
            ['code' => 'SER-002', 'category' => 'Servidores e datacenter', 'name' => 'Configuração de servidor Windows', 'description' => 'Configuração de servidor Windows e funções aprovadas pelo responsável do cliente.'],
            ['code' => 'SER-003', 'category' => 'Servidores e datacenter', 'name' => 'Configuração de servidor Linux', 'description' => 'Configuração de servidor Linux e serviços autorizados pelo responsável do cliente.'],
            ['code' => 'SER-004', 'category' => 'Servidores e datacenter', 'name' => 'Configuração de Active Directory, DNS ou DHCP', 'description' => 'Implantação ou ajuste de serviços de diretório e rede com plano de mudança aprovado.'],
            ['code' => 'SER-005', 'category' => 'Servidores e datacenter', 'name' => 'Implantação de virtualização', 'description' => 'Instalação ou configuração de plataforma de virtualização e máquinas virtuais.'],
            ['code' => 'SER-006', 'category' => 'Servidores e datacenter', 'name' => 'Configuração de backup e teste de restauração', 'description' => 'Configuração de rotina de backup e validação documentada de restauração.'],
            ['code' => 'SER-007', 'category' => 'Servidores e datacenter', 'name' => 'Monitoramento de servidores e ativos', 'description' => 'Configuração de monitoramento, indicadores e alertas para ativos de TI.'],
            ['code' => 'ELE-001', 'category' => 'Instalações elétricas para TI', 'name' => 'Instalação de ponto elétrico para equipamento de TI', 'description' => 'Instalação por profissional habilitado, conforme normas aplicáveis e projeto aprovado.'],
            ['code' => 'ELE-002', 'category' => 'Instalações elétricas para TI', 'name' => 'Adequação elétrica para rack e servidores', 'description' => 'Avaliação e adequação de alimentação elétrica por profissional habilitado e conforme normas aplicáveis.'],
            ['code' => 'ELE-003', 'category' => 'Instalações elétricas para TI', 'name' => 'Inspeção de aterramento e proteção elétrica', 'description' => 'Inspeção técnica de aterramento e proteção por profissional habilitado.'],
            ['code' => 'SEG-001', 'category' => 'Segurança e continuidade', 'name' => 'Avaliação de controles de segurança de TI', 'description' => 'Avaliação autorizada de configurações e controles de segurança, com relatório de recomendações.'],
            ['code' => 'SEG-002', 'category' => 'Segurança e continuidade', 'name' => 'Configuração de antivírus corporativo', 'description' => 'Instalação ou ajuste de solução corporativa de proteção de endpoints.'],
            ['code' => 'SEG-003', 'category' => 'Segurança e continuidade', 'name' => 'Plano e teste de continuidade de TI', 'description' => 'Revisão e teste documentado de procedimentos de continuidade e recuperação.'],
            ['code' => 'SUP-001', 'category' => 'Suporte técnico', 'name' => 'Atendimento técnico remoto', 'description' => 'Atendimento remoto autorizado para diagnóstico e suporte ao usuário.'],
            ['code' => 'SUP-002', 'category' => 'Suporte técnico', 'name' => 'Atendimento técnico presencial', 'description' => 'Atendimento presencial para diagnóstico, manutenção ou suporte de infraestrutura.'],
            ['code' => 'SUP-003', 'category' => 'Suporte técnico', 'name' => 'Documentação técnica pós-atendimento', 'description' => 'Registro de atividades realizadas, evidências e recomendações técnicas.'],
        ];
    }
}
