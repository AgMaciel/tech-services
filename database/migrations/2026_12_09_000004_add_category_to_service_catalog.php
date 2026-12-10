<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_catalog', function (Blueprint $table) {
            $table->string('category', 80)->default('Outros');
            $table->index(['tenant_id', 'category'], 'idx_service_catalog_tenant_category');
        });
    }

    public function down(): void
    {
        Schema::table('service_catalog', function (Blueprint $table) {
            $table->dropIndex('idx_service_catalog_tenant_category');
            $table->dropColumn('category');
        });
    }
};
