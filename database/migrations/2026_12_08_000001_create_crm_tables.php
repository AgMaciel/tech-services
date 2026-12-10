<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('code', 32);
            $table->string('name');
            $table->string('trade_name')->nullable();
            $table->string('document_number', 32);
            $table->string('type', 20)->default('B2B');
            $table->string('segment', 50)->nullable();
            $table->string('lifecycle_stage', 30)->default('lead');
            $table->unsignedTinyInteger('relationship_score')->default(50);
            $table->decimal('ltv_calculated', 12, 2)->default(0);
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'document_number'], 'idx_crm_cust_tenant_doc');
            $table->index(['tenant_id', 'lifecycle_stage'], 'idx_crm_cust_tenant_stage');
        });

        Schema::create('crm_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('crm_customers')->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('whatsapp', 32)->nullable();
            $table->string('role_position', 100)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->index(['tenant_id', 'customer_id'], 'idx_crm_cont_tenant_cust');
            $table->index(['tenant_id', 'email'], 'idx_crm_cont_tenant_email');
        });

        Schema::create('crm_social_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('crm_customers')->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('crm_contacts')->nullOnDelete();
            $table->string('network_name', 30);
            $table->string('social_user_id');
            $table->string('handle', 100)->nullable();
            $table->text('profile_url')->nullable();
            $table->unsignedInteger('follower_count')->default(0);
            $table->unsignedTinyInteger('influence_score')->default(0);
            $table->string('sentiment_index', 20)->default('neutral');
            $table->timestamp('last_interaction_at')->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'network_name', 'social_user_id'], 'idx_crm_soc_tenant_net_uid');
        });

        Schema::create('crm_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('crm_customers')->cascadeOnDelete();
            $table->string('title');
            $table->string('pipeline_stage', 50);
            $table->decimal('estimated_value', 12, 2)->default(0);
            $table->unsignedTinyInteger('probability_percentage')->default(20);
            $table->date('expected_close_date')->nullable();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('loss_reason')->nullable();
            $table->timestamps();

            $table->index(['tenant_id', 'pipeline_stage'], 'idx_crm_opp_tenant_stage');
        });

        Schema::create('crm_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('crm_customers')->cascadeOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained('crm_contacts')->nullOnDelete();
            $table->string('channel', 30);
            $table->string('direction', 10)->default('inbound');
            $table->string('summary');
            $table->text('details')->nullable();
            $table->decimal('sentiment_score', 3, 2)->nullable();
            $table->foreignId('related_ticket_id')->nullable();
            $table->foreignId('logged_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['tenant_id', 'customer_id'], 'idx_crm_inter_tenant_cust');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_interactions');
        Schema::dropIfExists('crm_opportunities');
        Schema::dropIfExists('crm_social_profiles');
        Schema::dropIfExists('crm_contacts');
        Schema::dropIfExists('crm_customers');
    }
};
