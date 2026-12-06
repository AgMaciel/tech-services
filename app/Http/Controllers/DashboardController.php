<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardController
{
    public function __invoke(): View
    {
        return view('dashboard.index', [
            'metrics' => [
                [
                    'label' => 'Chamados abertos',
                    'value' => '42',
                    'trend' => '−12%',
                    'context' => 'vs. mês anterior',
                    'tone' => 'blue',
                    'icon' => 'ticket',
                ],
                [
                    'label' => 'SLA cumprido',
                    'value' => '94,2%',
                    'trend' => '+1,8 p.p.',
                    'context' => 'vs. mês anterior',
                    'tone' => 'green',
                    'icon' => 'clock',
                ],
                [
                    'label' => 'OS em andamento',
                    'value' => '27',
                    'trend' => '5 atrasadas',
                    'context' => 'exigem ação',
                    'tone' => 'amber',
                    'icon' => 'wrench',
                ],
                [
                    'label' => 'Receita do mês',
                    'value' => 'R$ 184,6 mil',
                    'trend' => '+6,4%',
                    'context' => 'vs. mês anterior',
                    'tone' => 'indigo',
                    'icon' => 'wallet',
                ],
            ],
            'chart' => [
                ['day' => '03', 'opened' => 42, 'resolved' => 31],
                ['day' => '04', 'opened' => 57, 'resolved' => 44],
                ['day' => '05', 'opened' => 35, 'resolved' => 39],
                ['day' => '06', 'opened' => 68, 'resolved' => 54],
                ['day' => '07', 'opened' => 50, 'resolved' => 47],
                ['day' => '08', 'opened' => 76, 'resolved' => 62],
                ['day' => '09', 'opened' => 44, 'resolved' => 51],
                ['day' => '10', 'opened' => 61, 'resolved' => 52],
                ['day' => '11', 'opened' => 48, 'resolved' => 58],
                ['day' => '12', 'opened' => 82, 'resolved' => 69],
                ['day' => '13', 'opened' => 56, 'resolved' => 63],
                ['day' => '14', 'opened' => 72, 'resolved' => 60],
                ['day' => '15', 'opened' => 64, 'resolved' => 75],
                ['day' => '16', 'opened' => 51, 'resolved' => 68],
            ],
            'activities' => [
                [
                    'title' => 'Chamado #4821 escalado para o nível 2',
                    'module' => 'HelpDesk',
                    'time' => 'há 10 min',
                    'tone' => 'red',
                ],
                [
                    'title' => 'OS #1093 concluída por Carlos Lima',
                    'module' => 'Operações',
                    'time' => 'há 32 min',
                    'tone' => 'green',
                ],
                [
                    'title' => 'Proposta #217 aprovada por Mercado Bela Vista',
                    'module' => 'Comercial',
                    'time' => 'há 1 h',
                    'tone' => 'blue',
                ],
                [
                    'title' => 'Fatura #8841 vencida há 2 dias',
                    'module' => 'Financeiro',
                    'time' => 'há 3 h',
                    'tone' => 'amber',
                ],
                [
                    'title' => 'Novo técnico convidado para a equipe',
                    'module' => 'Segurança',
                    'time' => 'há 5 h',
                    'tone' => 'indigo',
                ],
            ],
            'serviceOrders' => [
                [
                    'number' => 'OS-1093',
                    'customer' => 'Mercado Bela Vista',
                    'service' => 'Manutenção preventiva',
                    'technician' => 'Carlos Lima',
                    'status' => 'Concluída',
                    'tone' => 'green',
                    'deadline' => '16/11',
                ],
                [
                    'number' => 'OS-1094',
                    'customer' => 'Clínica Aurora',
                    'service' => 'Instalação de câmeras',
                    'technician' => 'Paula Nogueira',
                    'status' => 'Em andamento',
                    'tone' => 'blue',
                    'deadline' => '17/11',
                ],
                [
                    'number' => 'OS-1089',
                    'customer' => 'Escola Horizonte',
                    'service' => 'Reparo de rede',
                    'technician' => 'Rafael Costa',
                    'status' => 'Atrasada',
                    'tone' => 'red',
                    'deadline' => '13/11',
                ],
                [
                    'number' => 'OS-1097',
                    'customer' => 'Padaria Pão Nobre',
                    'service' => 'Troca de compressor',
                    'technician' => 'Carlos Lima',
                    'status' => 'Aguardando peça',
                    'tone' => 'amber',
                    'deadline' => '19/11',
                ],
                [
                    'number' => 'OS-1099',
                    'customer' => 'Condomínio Vista Azul',
                    'service' => 'Revisão elétrica',
                    'technician' => 'Paula Nogueira',
                    'status' => 'Em andamento',
                    'tone' => 'blue',
                    'deadline' => '18/11',
                ],
            ],
            'appointments' => [
                ['time' => '08:00', 'technician' => 'Carlos Lima', 'customer' => 'Mercado Bela Vista'],
                ['time' => '10:30', 'technician' => 'Paula Nogueira', 'customer' => 'Clínica Aurora'],
                ['time' => '13:30', 'technician' => 'Rafael Costa', 'customer' => 'Escola Horizonte'],
                ['time' => '16:00', 'technician' => 'Carlos Lima', 'customer' => 'Padaria Pão Nobre'],
            ],
        ]);
    }
}
