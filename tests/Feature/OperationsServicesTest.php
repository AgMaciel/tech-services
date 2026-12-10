<?php

namespace Tests\Feature;

use App\Models\CRM\Customer;
use App\Models\ServiceCatalog;
use App\Models\ServiceOrder;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OperationsServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_services_or_operations(): void
    {
        $this->get(route('services.index'))
            ->assertRedirect(route('login'));

        $this->get(route('operations.index'))
            ->assertRedirect(route('login'));
    }

    public function test_new_tenant_receives_the_default_service_catalog(): void
    {
        $this->post(route('register.store'), [
            'tenant_name' => 'Empresa de Teste',
            'name' => 'Pessoa Administradora',
            'email' => 'services-owner@example.com',
            'password' => 'Strong-Passphrase-2030!',
            'password_confirmation' => 'Strong-Passphrase-2030!',
        ])->assertRedirect(route('helpdesk.index'));

        $tenantId = Tenant::query()->value('id');

        $this->assertDatabaseHas('service_catalog', [
            'tenant_id' => $tenantId,
            'code' => 'CAB-003',
            'name' => 'Instalação e organização de patch panel',
            'base_price' => null,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('service_catalog', [
            'tenant_id' => $tenantId,
            'code' => 'ELE-001',
            'category' => 'Instalações elétricas para TI',
        ]);
    }

    public function test_user_can_manage_a_tenant_service_catalog_item(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->post(route('services.catalog.store'), [
                'code' => 'CUSTOM-001',
                'category' => 'Infraestrutura',
                'name' => 'Serviço personalizado',
                'description' => 'Escopo definido por esta empresa.',
                'base_price' => '125.00',
                'estimated_duration_minutes' => 90,
                'is_active' => true,
            ])
            ->assertRedirect(route('services.index'));

        $service = ServiceCatalog::query()->where('code', 'CUSTOM-001')->firstOrFail();
        $this->assertSame($tenant->id, $service->tenant_id);

        $this->patch(route('services.catalog.update', $service), [
            'code' => 'CUSTOM-001',
            'category' => 'Redes',
            'name' => 'Serviço personalizado revisado',
            'description' => 'Escopo atualizado.',
            'base_price' => '150.00',
            'estimated_duration_minutes' => 120,
            'is_active' => false,
        ])->assertRedirect(route('services.index'));

        $this->assertDatabaseHas('service_catalog', [
            'id' => $service->id,
            'category' => 'Redes',
            'name' => 'Serviço personalizado revisado',
            'is_active' => false,
        ]);

        $this->get(route('services.index'))
            ->assertOk()
            ->assertSee('Catálogo de serviços')
            ->assertSee('Serviço personalizado revisado');
    }

    public function test_service_order_flows_into_operations_and_records_status_history(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $customer = $this->createCustomer($tenant, $user, 'Cliente de Operações');
        $service = $this->createService($tenant, $user);
        $scheduledAt = now()->addDay()->startOfHour();
        $dueAt = $scheduledAt->copy()->addHours(3);

        $this->actingAs($user)
            ->post(route('services.orders.store'), [
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'assigned_to' => $user->id,
                'title' => 'Organizar rack principal',
                'description' => 'Identificar conexões e atualizar documentação.',
                'priority' => 'high',
                'scheduled_at' => $scheduledAt->format('Y-m-d\TH:i'),
                'due_at' => $dueAt->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('operations.index'));

        $order = ServiceOrder::query()->firstOrFail();
        $this->assertSame('scheduled', $order->status);
        $this->assertSame($tenant->id, $order->tenant_id);
        $this->assertSame($customer->id, $order->customer_id);
        $this->assertSame($service->id, $order->service_id);
        $this->assertSame('125.00', $order->estimated_cost);
        $this->assertDatabaseHas('service_order_updates', [
            'service_order_id' => $order->id,
            'from_status' => null,
            'to_status' => 'scheduled',
        ]);

        $this->get(route('operations.index'))
            ->assertOk()
            ->assertSee('Organizar rack principal')
            ->assertSee('Cliente de Operações');

        $this->patch(route('operations.orders.status', $order), [
            'status' => 'in_progress',
            'note' => 'Técnico iniciou o atendimento.',
        ])->assertRedirect(route('operations.index'));

        $this->assertDatabaseHas('service_orders', [
            'id' => $order->id,
            'status' => 'in_progress',
        ]);
        $this->assertNotNull($order->fresh()->started_at);

        $this->patch(route('operations.orders.status', $order), [
            'status' => 'completed',
            'note' => 'Serviço finalizado e documentado.',
        ])->assertRedirect(route('operations.index'));

        $this->assertDatabaseHas('service_orders', [
            'id' => $order->id,
            'status' => 'completed',
            'completion_notes' => 'Serviço finalizado e documentado.',
        ]);
        $this->assertDatabaseCount('service_order_updates', 3);
    }

    public function test_user_cannot_create_orders_using_another_tenant_data(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $otherTenant = Tenant::factory()->create();
        $otherUser = User::factory()->create(['tenant_id' => $otherTenant->id]);
        $customer = $this->createCustomer($otherTenant, $otherUser, 'Cliente de Outro Tenant');
        $service = $this->createService($otherTenant, $otherUser);

        $this->actingAs($user)
            ->post(route('services.orders.store'), [
                'customer_id' => $customer->id,
                'service_id' => $service->id,
                'assigned_to' => $otherUser->id,
                'title' => 'Ordem fora do tenant',
                'priority' => 'normal',
            ])
            ->assertSessionHasErrors(['customer_id', 'service_id', 'assigned_to']);

        $this->assertDatabaseCount('service_orders', 0);
    }

    public function test_cancellation_requires_a_reason_and_terminal_orders_cannot_advance(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $customer = $this->createCustomer($tenant, $user, 'Cliente para Cancelamento');
        $order = $this->createOrder($tenant, $user, $customer);

        $this->actingAs($user)
            ->patch(route('operations.orders.status', $order), [
                'status' => 'cancelled',
            ])
            ->assertSessionHasErrors('note');

        $this->patch(route('operations.orders.status', $order), [
            'status' => 'cancelled',
            'note' => 'Cliente cancelou o atendimento.',
        ])->assertRedirect(route('operations.index'));

        $this->patch(route('operations.orders.status', $order), [
            'status' => 'in_progress',
        ])->assertSessionHasErrors('status');

        $this->assertDatabaseHas('service_orders', [
            'id' => $order->id,
            'status' => 'cancelled',
        ]);
    }

    public function test_user_cannot_update_another_tenant_catalog_item(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $otherTenant = Tenant::factory()->create();
        $otherUser = User::factory()->create(['tenant_id' => $otherTenant->id]);
        $service = $this->createService($otherTenant, $otherUser);

        $this->actingAs($user)
            ->patch(route('services.catalog.update', $service), [
                'code' => $service->code,
                'category' => $service->category,
                'name' => 'Tentativa de alteração',
                'base_price' => '0.00',
                'is_active' => true,
            ])
            ->assertNotFound();

        $this->assertDatabaseMissing('service_catalog', [
            'id' => $service->id,
            'name' => 'Tentativa de alteração',
        ]);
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

    private function createService(Tenant $tenant, User $user): ServiceCatalog
    {
        return ServiceCatalog::query()->create([
            'tenant_id' => $tenant->id,
            'created_by' => $user->id,
            'code' => 'SRV-'.$tenant->id,
            'category' => 'Infraestrutura de TI',
            'name' => 'Manutenção de equipamento',
            'base_price' => '125.00',
            'is_active' => true,
        ]);
    }

    private function createOrder(Tenant $tenant, User $user, Customer $customer): ServiceOrder
    {
        return ServiceOrder::query()->create([
            'tenant_id' => $tenant->id,
            'customer_id' => $customer->id,
            'created_by' => $user->id,
            'order_number' => 'OS-'.Str::upper((string) Str::uuid()),
            'title' => 'Ordem em andamento',
            'status' => 'scheduled',
            'priority' => 'normal',
        ]);
    }
}
