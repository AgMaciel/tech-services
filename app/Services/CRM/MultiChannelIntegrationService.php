<?php

namespace App\Services\CRM;

use App\Models\CRM\Customer;
use App\Models\CRM\Interaction;

class MultiChannelIntegrationService
{
    public function logInteraction(
        Customer $customer,
        int $userId,
        string $channel,
        string $direction,
        string $summary,
        ?string $details = null,
        ?float $sentimentScore = null,
        ?int $contactId = null,
    ): Interaction {
        $interaction = new Interaction([
            'channel' => $channel,
            'direction' => $direction,
            'summary' => $summary,
            'details' => $details,
            'sentiment_score' => $sentimentScore,
            'contact_id' => $contactId,
            'logged_by' => $userId,
        ]);
        $interaction->tenant_id = $customer->tenant_id;
        $interaction->customer()->associate($customer);
        $interaction->save();

        return $interaction;
    }
}
