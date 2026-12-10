<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Opportunity extends Model
{
    protected $table = 'crm_opportunities';

    public const STAGES = [
        'qualification' => 'Qualificação',
        'proposal' => 'Proposta',
        'negotiation' => 'Negociação',
        'closed_won' => 'Ganha',
        'closed_lost' => 'Perdida',
    ];

    protected $fillable = [
        'title', 'pipeline_stage', 'estimated_value', 'probability_percentage',
        'expected_close_date', 'assigned_user_id', 'loss_reason',
    ];

    protected function casts(): array
    {
        return [
            'estimated_value' => 'decimal:2',
            'probability_percentage' => 'integer',
            'expected_close_date' => 'date',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}
