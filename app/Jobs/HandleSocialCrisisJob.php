<?php

namespace App\Jobs;

use App\Models\CRM\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class HandleSocialCrisisJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $tenantId,
        public int $customerId,
        public string $content,
        public float $sentimentScore,
    ) {}

    public function handle(): void
    {
        if ($this->sentimentScore > -0.70) {
            return;
        }

        $customer = Customer::query()
            ->where('tenant_id', $this->tenantId)
            ->find($this->customerId);
        if (! $customer) {
            return;
        }

        $systemUser = User::query()
            ->where('tenant_id', $this->tenantId)
            ->orderBy('id')
            ->first();
        if (! $systemUser) {
            return;
        }

        Ticket::query()->create([
            'tenant_id' => $this->tenantId,
            'customer_id' => $customer->id,
            'created_by' => $systemUser->id,
            'subject' => '[ALERTA DE CRISE SOCIAL] Menção negativa',
            'type' => 'bug',
            'severity' => 'P1',
            'module' => 'crm',
            'environment' => 'production',
            'endpoint' => null,
            'description' => "Conteúdo capturado: {$this->content}\nScore de sentimento: {$this->sentimentScore}",
            'status' => 'open',
        ]);
    }
}
