<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    public const TYPES = [
        'bug' => 'Bug',
        'maintenance' => 'Manutenção',
        'enhancement' => 'Evolutiva',
        'new_feature' => 'Nova funcionalidade',
    ];

    public const SEVERITIES = [
        'P1' => 'Crítico',
        'P2' => 'Alto',
        'P3' => 'Normal',
        'P4' => 'Baixo',
    ];

    public const MODULES = [
        'tenant' => 'Tenant',
        'security' => 'Segurança',
        'crm' => 'CRM',
        'services' => 'Serviços',
        'helpdesk' => 'HelpDesk',
        'operations' => 'Operações',
        'commercial' => 'Comercial',
        'financial' => 'Financeiro',
        'notifications' => 'Notificações',
        'reports' => 'Relatórios',
    ];

    public const ENVIRONMENTS = [
        'production' => 'Produção',
        'staging' => 'Staging',
        'development' => 'Desenvolvimento',
    ];

    public const STATUSES = [
        'open' => 'Aberto',
        'triage' => 'Em triagem',
        'in_progress' => 'Em andamento',
        'waiting_customer' => 'Aguardando cliente',
        'resolved' => 'Resolvido',
        'closed' => 'Fechado',
    ];

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'subject',
        'type',
        'severity',
        'module',
        'environment',
        'endpoint',
        'description',
        'status',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(\App\Models\CRM\Customer::class, 'customer_id');
    }

    public function getReferenceAttribute(): string
    {
        return 'HD-'.str_pad((string) $this->getKey(), 6, '0', STR_PAD_LEFT);
    }
}
