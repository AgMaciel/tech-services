<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpDeskTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_must_sign_in_to_access_helpdesk(): void
    {
        $this->get(route('helpdesk.index'))
            ->assertRedirect(route('login'));
    }

    public function test_registration_creates_a_tenant_and_signs_in_the_user(): void
    {
        $this->post(route('register.store'), [
            'tenant_name' => 'Alfa Climatização',
            'name' => 'Marina Ribeiro',
            'email' => 'marina@example.com',
            'password' => 'Strong-Passphrase-2030!',
            'password_confirmation' => 'Strong-Passphrase-2030!',
        ])->assertRedirect(route('helpdesk.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('tenants', ['name' => 'Alfa Climatização']);
        $this->assertDatabaseHas('users', [
            'email' => 'marina@example.com',
            'tenant_id' => Tenant::query()->value('id'),
        ]);
    }

    public function test_a_user_can_create_and_view_a_ticket_in_their_tenant(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->post(route('helpdesk.store'), $this->ticketData())
            ->assertRedirect(route('helpdesk.show', 1));

        $ticket = Ticket::query()->firstOrFail();

        $this->assertSame($tenant->id, $ticket->tenant_id);
        $this->assertSame($user->id, $ticket->created_by);
        $this->assertSame('open', $ticket->status);

        $this->get(route('helpdesk.index'))
            ->assertOk()
            ->assertSee('Falha ao gerar relatório')
            ->assertSee($ticket->reference);

        $this->get(route('helpdesk.show', $ticket))
            ->assertOk()
            ->assertSee('Passos para reproduzir o problema');
    }

    public function test_tickets_from_another_tenant_are_not_visible(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $otherTenant = Tenant::factory()->create();
        $otherUser = User::factory()->create(['tenant_id' => $otherTenant->id]);
        $ticket = new Ticket($this->ticketData('Informação confidencial'));
        $ticket->tenant()->associate($otherTenant);
        $ticket->creator()->associate($otherUser);
        $ticket->save();

        $this->actingAs($user)
            ->get(route('helpdesk.index'))
            ->assertOk()
            ->assertDontSee('Informação confidencial');

        $this->get(route('helpdesk.show', $ticket))
            ->assertNotFound();
    }

    public function test_ticket_fields_are_validated_before_storage(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->post(route('helpdesk.store'), $this->ticketData('Chamado inválido', ['severity' => 'P0']))
            ->assertSessionHasErrors('severity');

        $this->assertDatabaseCount('tickets', 0);
    }

    private function ticketData(string $description = 'Passos para reproduzir o problema', array $overrides = []): array
    {
        return array_merge([
            'subject' => 'Falha ao gerar relatório',
            'type' => 'bug',
            'severity' => 'P2',
            'module' => 'reports',
            'environment' => 'production',
            'endpoint' => '/api/v1/reports',
            'description' => $description,
        ], $overrides);
    }
}
