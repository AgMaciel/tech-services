<?php

namespace App\Models\CRM;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'crm_customers';

    public const TYPES = ['B2B' => 'Pessoa jurídica', 'B2C' => 'Pessoa física'];
    public const LIFECYCLE_STAGES = [
        'lead' => 'Lead',
        'prospect' => 'Prospect',
        'customer' => 'Cliente',
        'churned' => 'Perdido',
    ];

    protected $fillable = [
        'code', 'name', 'trade_name', 'document_number', 'type', 'segment',
        'lifecycle_stage', 'relationship_score', 'ltv_calculated', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'relationship_score' => 'integer',
            'ltv_calculated' => 'decimal:2',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'customer_id');
    }

    public function socialProfiles(): HasMany
    {
        return $this->hasMany(SocialProfile::class, 'customer_id');
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(Opportunity::class, 'customer_id');
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(Interaction::class, 'customer_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(\App\Models\Ticket::class, 'customer_id');
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(\App\Models\ServiceOrder::class, 'customer_id');
    }
}
