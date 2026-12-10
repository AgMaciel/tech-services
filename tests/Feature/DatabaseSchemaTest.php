ch-services<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_helpdesk_schema_supports_assignment_sla_comments_attachments_and_history(): void
    {
        $this->assertTrue(Schema::hasColumns('tickets', [
            'tenant_id',
            'customer_id',
            'created_by',
            'assigned_to',
            'first_response_due_at',
            'resolution_due_at',
            'first_responded_at',
            'resolved_at',
            'closed_at',
        ]));
        $this->assertTrue(Schema::hasColumns('ticket_comments', [
            'tenant_id',
            'ticket_id',
            'user_id',
            'body',
            'is_internal',
        ]));
        $this->assertTrue(Schema::hasColumns('ticket_attachments', [
            'tenant_id',
            'ticket_id',
            'uploaded_by',
            'storage_path',
            'byte_size',
        ]));
        $this->assertTrue(Schema::hasColumns('ticket_status_history', [
            'tenant_id',
            'ticket_id',
            'changed_by',
            'from_status',
            'to_status',
            'note',
        ]));
    }

    public function test_service_schema_supports_catalog_orders_line_items_and_history(): void
    {
        $this->assertTrue(Schema::hasColumns('service_catalog', [
            'tenant_id',
            'code',
            'name',
            'base_price',
            'estimated_duration_minutes',
            'is_active',
        ]));
        $this->assertTrue(Schema::hasColumns('service_orders', [
            'tenant_id',
            'customer_id',
            'service_id',
            'assigned_to',
            'created_by',
            'order_number',
            'status',
            'priority',
            'scheduled_at',
            'completed_at',
        ]));
        $this->assertTrue(Schema::hasColumns('service_order_items', [
            'tenant_id',
            'service_order_id',
            'service_id',
            'quantity',
            'unit_price',
            'total_amount',
        ]));
        $this->assertTrue(Schema::hasColumns('service_order_updates', [
            'tenant_id',
            'service_order_id',
            'updated_by',
            'from_status',
            'to_status',
            'note',
        ]));
    }
}
