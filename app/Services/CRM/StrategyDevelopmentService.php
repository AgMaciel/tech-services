<?php

namespace App\Services\CRM;

use App\Models\CRM\Customer;

class StrategyDevelopmentService
{
    public function segmentCustomerBase(int $tenantId): array
    {
        $customers = Customer::query()
            ->where('tenant_id', $tenantId)
            ->get();

        return [
            'tier_1_individualized' => $customers->filter(fn (Customer $customer) => (float) $customer->ltv_calculated > 100000),
            'tier_2_managed' => $customers->filter(fn (Customer $customer) => (float) $customer->ltv_calculated >= 25000
                && (float) $customer->ltv_calculated <= 100000),
            'tier_3_transactional' => $customers->filter(fn (Customer $customer) => (float) $customer->ltv_calculated < 25000),
        ];
    }
}
