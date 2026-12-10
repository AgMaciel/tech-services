<?php

namespace App\Models;

use App\Models\CRM\Customer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceOrder extends Model
{
    use SoftDeletes;

    public const STATUSES = [
        'scheduled' => 'Agendada',
        'in_progress' => 'Em andamento',
        'waiting_parts' => 'Aguardando peça',
        'waiting_customer' => 'Aguardando cliente',
        'completed' => 'Concluída',
        'cancelled' => 'Cancelada',
    ];

    public const TRANSITIONS = [
        'scheduled' => ['in_progress', 'cancelled'],
        'in_progress' => ['waiting_parts', 'waiting_customer', 'completed', 'cancelled'],
        'waiting_parts' => ['in_progress', 'cancelled'],
        'waiting_customer' => ['in_progress', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public const PRIORITIES = [
        'urgent' => 'Urgente',
        'high' => 'Alta',
        'normal' => 'Normal',
        'low' => 'Baixa',
    ];

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'service_id',
        'assigned_to',
        'created_by',
        'order_number',
        'title',
        'description',
        'status',
        'priority',
        'scheduled_at',
        'due_at',
        'started_at',
        'completed_at',
        'estimated_cost',
        'total_amount',
        'completion_notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'due_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'estimated_cost' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(ServiceCatalog::class, 'service_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ServiceOrderItem::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ServiceOrderUpdate::class);
    }
}
