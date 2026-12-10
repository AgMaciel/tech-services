<?php

namespace App\Http\Controllers\Commercial;

use App\Http\Controllers\Controller;
use App\Http\Requests\Commercial\StoreCommercialOpportunityRequest;
use App\Http\Requests\Commercial\UpdateCommercialOpportunityRequest;
use App\Models\CRM\Customer;
use App\Models\CRM\Opportunity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OpportunityController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = $request->user()->tenant_id;
        $filters = $request->validate([
            'stage' => ['nullable', 'string', 'in:'.implode(',', array_keys(Opportunity::STAGES))],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $opportunities = Opportunity::query()
            ->where('tenant_id', $tenantId)
            ->with(['customer', 'assignee'])
            ->when($filters['stage'] ?? null, fn ($query, $stage) => $query->where('pipeline_stage', $stage))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($customerQuery) => $customerQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $openStages = ['qualification', 'proposal', 'negotiation'];

        return view('commercial.opportunities.index', [
            'opportunities' => $opportunities,
            'stages' => Opportunity::STAGES,
            'filters' => $filters,
            'customers' => Customer::query()
                ->where('tenant_id', $tenantId)
                ->orderBy('name')
                ->get(['id', 'name']),
            'assignees' => $request->user()->tenant->users()->orderBy('name')->get(['id', 'name']),
            'summary' => [
                'open_count' => Opportunity::query()->where('tenant_id', $tenantId)->whereIn('pipeline_stage', $openStages)->count(),
                'open_value' => Opportunity::query()->where('tenant_id', $tenantId)->whereIn('pipeline_stage', $openStages)->sum('estimated_value'),
                'won_value' => Opportunity::query()->where('tenant_id', $tenantId)->where('pipeline_stage', 'closed_won')->sum('estimated_value'),
            ],
        ]);
    }

    public function store(StoreCommercialOpportunityRequest $request): RedirectResponse
    {
        Gate::authorize('create', Opportunity::class);

        $validated = $request->validated();
        $customerId = $validated['customer_id'];
        unset($validated['customer_id']);

        $customer = Customer::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->findOrFail($customerId);

        if ($validated['pipeline_stage'] !== 'closed_lost') {
            $validated['loss_reason'] = null;
        }

        $opportunity = new Opportunity($validated);
        $opportunity->tenant_id = $request->user()->tenant_id;
        $opportunity->customer()->associate($customer);
        $opportunity->save();

        return redirect()
            ->route('commercial.index')
            ->with('status', 'Oportunidade criada no pipeline.');
    }

    public function update(
        UpdateCommercialOpportunityRequest $request,
        Opportunity $opportunity,
    ): RedirectResponse {
        abort_unless($opportunity->tenant_id === $request->user()->tenant_id, 404);
        Gate::authorize('update', $opportunity);

        $validated = $request->validated();

        if ($validated['pipeline_stage'] !== 'closed_lost') {
            $validated['loss_reason'] = null;
        }

        $opportunity->update($validated);

        return redirect()
            ->route('commercial.index')
            ->with('status', 'Etapa comercial atualizada.');
    }
}
