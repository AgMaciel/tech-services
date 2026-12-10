<?php

namespace App\Http\Controllers\Services;

use App\Http\Controllers\Controller;
use App\Http\Requests\Services\StoreServiceCatalogRequest;
use App\Http\Requests\Services\UpdateServiceCatalogRequest;
use App\Models\CRM\Customer;
use App\Models\ServiceCatalog;
use App\Models\ServiceOrder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ServiceCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = $request->user()->tenant_id;
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:80'],
            'active' => ['nullable', 'in:0,1'],
        ]);

        $catalog = ServiceCatalog::query()
            ->where('tenant_id', $tenantId)
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when(isset($filters['active']), fn ($query) => $query->where('is_active', (bool) $filters['active']))
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('services.index', [
            'catalog' => $catalog,
            'filters' => $filters,
            'categories' => ServiceCatalog::query()
                ->where('tenant_id', $tenantId)
                ->distinct()
                ->orderBy('category')
                ->pluck('category'),
            'activeServices' => ServiceCatalog::query()
                ->where('tenant_id', $tenantId)
                ->where('is_active', true)
                ->orderBy('category')
                ->orderBy('name')
                ->get(['id', 'category', 'name', 'base_price', 'estimated_duration_minutes']),
            'customers' => Customer::query()
                ->where('tenant_id', $tenantId)
                ->orderBy('name')
                ->get(['id', 'name']),
            'assignees' => $request->user()->tenant->users()->orderBy('name')->get(['id', 'name']),
            'summary' => [
                'active_services' => ServiceCatalog::query()->where('tenant_id', $tenantId)->where('is_active', true)->count(),
                'open_orders' => ServiceOrder::query()
                    ->where('tenant_id', $tenantId)
                    ->whereNotIn('status', ['completed', 'cancelled'])
                    ->count(),
            ],
        ]);
    }

    public function store(StoreServiceCatalogRequest $request): RedirectResponse
    {
        ServiceCatalog::query()->create([
            ...$request->validated(),
            'tenant_id' => $request->user()->tenant_id,
            'created_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('services.index')
            ->with('status', 'Serviço adicionado ao catálogo.');
    }

    public function update(
        UpdateServiceCatalogRequest $request,
        ServiceCatalog $service,
    ): RedirectResponse {
        $service = ServiceCatalog::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->findOrFail($service->id);

        $service->update($request->validated());

        return redirect()
            ->route('services.index')
            ->with('status', 'Serviço atualizado.');
    }
}
