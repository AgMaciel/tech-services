<?php

namespace Tests\Feature;

use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_renders_the_operational_view(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Painel operacional')
            ->assertSee('Dados demonstrativos')
            ->assertSee('Mercado Bela Vista');
    }

    public function test_api_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertExactJson(['status' => 'ok']);
    }
}
