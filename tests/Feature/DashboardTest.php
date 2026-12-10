<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_before_accessing_dashboard(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_renders_for_authenticated_users(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Painel operacional')
            ->assertSee('Dados demonstrativos')
            ->assertSee('Mercado Bela Vista')
            ->assertSee($tenant->name)
            ->assertSee($user->name)
            ->assertSee(route('crm.customers.index'), false)
            ->assertSee(route('commercial.index'), false)
            ->assertSee(route('operations.index'), false)
            ->assertSee(route('services.index'), false)
            ->assertSee('Sair da conta')
            ->assertSee(route('logout'), false);
    }

    public function test_user_is_returned_to_dashboard_after_signing_in_from_homepage(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->get('/')
            ->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Painel operacional');
    }

    public function test_user_can_log_out_from_dashboard(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_api_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);
    }
}
