<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_catalog', function (Blueprint $table) {
            $table->decimal('base_price', 12, 2)->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        DB::table('service_catalog')
            ->whereNull('base_price')
            ->update(['base_price' => 0]);

        Schema::table('service_catalog', function (Blueprint $table) {
            $table->decimal('base_price', 12, 2)->default(0)->nullable(false)->change();
        });
    }
};
