<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('customer_id')
                ->nullable()
                ->after('tenant_id')
                ->constrained('crm_customers')
                ->nullOnDelete();

            $table->index(['tenant_id', 'customer_id'], 'idx_tickets_tenant_customer');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropIndex('idx_tickets_tenant_customer');
            $table->dropConstrainedForeignId('customer_id');
        });
    }
};
