<?php

namespace App\Services\CRM;

use App\Models\CRM\Customer;

class ValueCreationService
{
    public function calculateCustomerLTV(
        Customer $customer,
        float $monthlyRevenue,
        float $marginPercentage,
        float $monthlyChurnRate,
    ): float {
        if ($monthlyChurnRate <= 0) {
            $monthlyChurnRate = 0.01;
        }

        $ltv = ($monthlyRevenue * $marginPercentage) / $monthlyChurnRate;
        $customer->update(['ltv_calculated' => round($ltv, 2)]);

        return (float) $ltv;
    }
}
