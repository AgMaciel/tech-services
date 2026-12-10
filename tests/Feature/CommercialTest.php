<?php

namespace Tests\Feature;

use App\Models\CRM\Customer;
use App\Models\CRM\Opportunity;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommercialTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_the_commercial_pipeline(): void
    {
        $this->get(route('commercial.index'))
            ->assertRedirect(route('login'));
    }

    public function test_user_can_create_and_advance_a_tenant_opportunity(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $customer = $this->createCustomer($tenant, $user, 'Mercado Bela Vista');

        $this->actingAs($user)
            ->post(route('commercial.opportunities.store'), [
                'customer_id' => $customer->id,
                'title' => 'Contrato de manutenção anual',
                'pipeline_stage' => 'qualification',
                'estimated_value' => '18000.00',
                'probability_percentage' => 30,
                'assigned_user_id' => $user->id,
            ])
            ->assertRedirect(route('commercial.index'));

        $opportunity = Opportunity::query()->firstOrFail();
        $this->assertSame($tenant->id, $opportunity->tenant_id);
        $this->assertSame($customer->id, $opportunity->customer_id);

        $this->patch(route('commercial.opportunities.update', $opportunity), [
            'pipeline_stage' => 'proposal',
        ])->assertRedirect(route('commercial.index'));

        $this->assertDatabaseHas('crm_opportunities', [
            'id' => $opportunity->id,
            'pipeline_stage' => 'proposal',
        ]);

        $this->get(route('commercial.index'))
            ->assertOk()
            ->assertSee('Pipeline comercial')
            ->assertSee('Contrato de manutenção anual')
            ->assertSee('Mercado Bela Vista')
            ->assertSee(route('commercial.index'), false);
    }

    public function test_user_cannot_create_an_opportunity_for_another_tenant_customer(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $otherTenant = Tenant::factory()->create();
        $otherUser = User::factory()->create(['tenant_id' => $otherTenant->id]);
        $otherCustomer = $this->createCustomer($otherTenant, $otherUser, 'Cliente de outra empresa');

        $this->actingAs($user)
            ->post(route('commercial.opportunities.store'), [
                'customer_id' => $otherCustomer->id,
                'title' => 'Oportunidade inválida',
                'pipeline_stage' => 'qualification',
                'estimated_value' => '100.00',
                'probability_percentage' => 10,
            ])
            ->assertSessionHasErrors('customer_id');

        $this->assertDatabaseCount('crm_opportunities', 0);
    }

    public function test_user_cannot_update_another_tenant_opportunity(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $otherTenant = Tenant::factory()->create();
        $otherUser = User::factory()->create(['tenant_id' => $otherTenant->id]);
        $customer = $this->createCustomer($otherTenant, $otherUser, 'Cliente confidencial');
        $opportunity = new Opportunity([
            'title' => 'Proposta confidencial',
            'pipeline_stage' => 'qualification',
            'estimated_value' => 1000,
            'probability_percentage' => 20,
        ]);
        $opportunity->tenant_id = $otherTenant->id;
        $opportunity->customer()->associate($customer);
        $opportunity->save();

        $this->actingAs($user)
            ->patch(route('commercial.opportunities.update', $opportunity), [
                'pipeline_stage' => 'proposal',
            ])
            ->assertNotFound();

        $this->assertDatabaseHas('crm_opportunities', [
            'id' => $opportunity->id,
            'pipeline_stage' => 'qualification',
        ]);
    }

    public function test_lost_opportunity_requires_a_loss_reason(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $customer = $this->createCustomer($tenant, $user, 'Cliente de teste');
        $opportunity = new Opportunity([
            'title' => 'Contrato em negociação',
            'pipeline_stage' => 'negotiation',
            'estimated_value' => 5000,
            'probability_percentage' => 60,
        ]);
        $opportunity->tenant_id = $tenant->id;
        $opportunity->customer()->associate($customer);
        $opportunity->save();

        $this->actingAs($user)
            ->patch(route('commercial.opportunities.update', $opportunity), [
                'pipeline_stage' => 'closed_lost',
            ])
            ->assertSessionHasErrors('loss_reason');

        $this->patch(route('commercial.opportunities.update', $opportunity), [
            'pipeline_stage' => 'closed_lost',
            'loss_reason' => 'Cliente adiou o projeto',
        ])->assertRedirect(route('commercial.index'));
    }

    private function createCustomer(Tenant $tenant, User $user, string $name): Customer
    {
        $customer = new Customer([
            'code' => 'CLI-'.str_pad((string) $tenant->id, 6, '0', STR_PAD_LEFT),
            'name' => $name,
            'document_number' => substr(hash('sha256', $tenant->id.'-'.$name), 0, 16),
            'type' => 'B2B',
            'lifecycle_stage' => 'customer',
            'relationship_score' => 50,
            'ltv_calculated' => 0,
        ]);
        $customer->tenant_id = $tenant->id;
        $customer->created_by = $user->id;
        $customer->save();

        return $customer;
    }
}
