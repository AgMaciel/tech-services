<?php

namespace App\Services\CRM;

use App\Models\CRM\Customer;

class InformationManagementService
{
    public function getCustomer360View(int $tenantId, int $customerId): array
    {
        $customer = Customer::query()
            ->where('tenant_id', $tenantId)
            ->with([
                'contacts',
                'socialProfiles',
                'opportunities',
                'interactions' => fn ($query) => $query->latest(),
            ])
            ->findOrFail($customerId);

        return [
            'customer_profile' => $customer,
            'social_footprint' => $customer->socialProfiles,
            'opportunities' => [
                'open_value' => $customer->opportunities
                    ->whereNotIn('pipeline_stage', ['closed_won', 'closed_lost'])
                    ->sum('estimated_value'),
                'items' => $customer->opportunities,
            ],
            'interactions' => $customer->interactions,
        ];
    }
}
