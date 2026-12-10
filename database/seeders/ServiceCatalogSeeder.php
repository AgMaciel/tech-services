<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Services\Services\DefaultServiceCatalog;
use Illuminate\Database\Seeder;

class ServiceCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = app(DefaultServiceCatalog::class);

        Tenant::query()->eachById(function (Tenant $tenant) use ($catalog): void {
            $catalog->seedForTenant($tenant);
        });
    }
}
