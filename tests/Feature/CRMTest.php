<?php

namespace Tests\Feature;

use App\Models\CRM\Customer;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CRMTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_crm(): void
    {
        $this->get(route('crm.customers.index'))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_create_and_view_a_customer_in_their_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->post(route('crm.customers.store'), [
                'name' => 'Mercado Bela Vista',
                'trade_name' => 'Bela Vista',
                'document_number' => '12.345.678/0001-90',
                'type' => 'B2B',
                'segment' => 'Varejo',
                'lifecycle_stage' => 'customer',
                'relationship_score' => 75,
            ])
            ->assertRedirect();

        $customer = Customer::query()->firstOrFail();

        $this->assertSame($tenant->id, $customer->tenant_id);
        $this->assertSame($user->id, $customer->created_by);
        $this->assertSame('CLI-000001', $customer->code);

        $this->get(route('crm.customers.show', $customer))
            ->assertOk()
            ->assertSee('Mercado Bela Vista')
            ->assertSee('Contatos')
            ->assertSee('Pipeline');
    }

    public function test_customers_from_another_tenant_are_not_visible(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $otherTenant = Tenant::factory()->create();
        $otherUser = User::factory()->create(['tenant_id' => $otherTenant->id]);

        $customer = new Customer([
            'code' => 'CLI-000001',
            'name' => 'Empresa Confidencial',
            'document_number' => '99.999.999/0001-99',
            'type' => 'B2B',
            'lifecycle_stage' => 'lead',
            'relationship_score' => 50,
            'ltv_calculated' => 0,
        ]);
        $customer->tenant_id = $otherTenant->id;
        $customer->created_by = $otherUser->id;
        $customer->save();

        $this->actingAs($user)
            ->get(route('crm.customers.index'))
            ->assertOk()
            ->assertDontSee('Empresa Confidencial');

        $this->get(route('crm.customers.show', $customer))
            ->assertNotFound();
    }

    public function test_customer_document_is_unique_per_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $customer = new Customer([
            'code' => 'CLI-000001',
            'name' => 'Cliente existente',
            'document_number' => '11.111.111/0001-11',
            'type' => 'B2B',
            'lifecycle_stage' => 'lead',
            'relationship_score' => 50,
        ]);
        $customer->tenant_id = $tenant->id;
        $customer->created_by = $user->id;
        $customer->save();

        $this->actingAs($user)
            ->post(route('crm.customers.store'), [
                'name' => 'Cliente duplicado',
                'document_number' => '11.111.111/0001-11',
                'type' => 'B2B',
                'lifecycle_stage' => 'lead',
                'relationship_score' => 50,
            ])
            ->assertSessionHasErrors('document_number');

        $this->assertDatabaseCount('crm_customers', 1);
    }
}
