<?php

namespace App\Models\CRM;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialProfile extends Model
{
    protected $table = 'crm_social_profiles';

    protected $fillable = [
        'contact_id', 'network_name', 'social_user_id', 'handle', 'profile_url',
        'follower_count', 'influence_score', 'sentiment_index', 'last_interaction_at',
    ];

    protected function casts(): array
    {
        return [
            'follower_count' => 'integer',
            'influence_score' => 'integer',
            'last_interaction_at' => 'datetime',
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
}
