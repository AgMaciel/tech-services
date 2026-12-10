<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interaction extends Model
{
    protected $table = 'crm_interactions';

    public const UPDATED_AT = null;

    public const CHANNELS = [
        'email' => 'E-mail',
        'phone' => 'Telefone',
        'whatsapp' => 'WhatsApp',
        'social_media' => 'Rede social',
        'ticket' => 'Chamado',
        'meeting' => 'Reunião',
    ];

    protected $fillable = [
        'contact_id', 'channel', 'direction', 'summary', 'details',
        'sentiment_score', 'related_ticket_id', 'logged_by',
    ];

    protected function casts(): array
    {
        return [
            'sentiment_score' => 'decimal:2',
            'created_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function logger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}
