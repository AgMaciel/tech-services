<?php

namespace App\Http\Controllers\Operations;

use App\Http\Controllers\Controller;
use App\Http\Requests\Operations\StoreServiceOrderRequest;
use App\Http\Requests\Operations\UpdateServiceOrderStatusRequest;
use App\Models\ServiceCatalog;
use App\Models\ServiceOrder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ServiceOrderController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = $request->user()->tenant_id;
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', Rule::in(array_keys(ServiceOrder::STATUSES))],
            'date' => ['nullable', 'date'],
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('tenant_id', $tenantId),
            ],
        ]);
        $activeStatuses = array_diff(array_keys(ServiceOrder::STATUSES), ['completed', 'cancelled']);
        $orders = ServiceOrder::query()
            ->where('tenant_id', $tenantId)
            ->with(['customer', 'service', 'assignee', 'updates.user'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('order_number', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['date'] ?? null, fn ($query, $date) => $query->whereDate('scheduled_at', $date))
            ->when(isset($filters['assigned_to']), fn ($query) => $query->where('assigned_to', $filters['assigned_to']))
            ->orderByRaw('scheduled_at IS NULL')
            ->orderBy('scheduled_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $activeOrders = ServiceOrder::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('status', $activeStatuses);

        return view('operations.index', [
            'orders' => $orders,
            'filters' => $filters,
            'statuses' => ServiceOrder::STATUSES,
            'priorities' => ServiceOrder::PRIORITIES,
            'transitions' => ServiceOrder::TRANSITIONS,
            'assignees' => $request->user()->tenant->users()->orderBy('name')->get(['id', 'name']),
            'summary' => [
                'active' => (clone $activeOrders)->count(),
                'scheduled_today' => (clone $activeOrders)->whereDate('scheduled_at', today())->count(),
                'unassigned' => (clone $activeOrders)->whereNull('assigned_to')->count(),
                'overdue' => (clone $activeOrders)->whereNotNull('due_at')->where('due_at', '<', now())->count(),
            ],
        ]);
    }

    public function store(StoreServiceOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $order = DB::transaction(function () use ($validated, $request): ServiceOrder {
            $service = isset($validated['service_id'])
                ? ServiceCatalog::query()
                    ->where('tenant_id', $request->user()->tenant_id)
                    ->findOrFail($validated['service_id'])
                : null;

            $order = ServiceOrder::query()->create([
                ...$validated,
                'tenant_id' => $request->user()->tenant_id,
                'created_by' => $request->user()->id,
                'order_number' => 'OS-'.Str::upper((string) Str::uuid()),
                'status' => 'scheduled',
                'estimated_cost' => $validated['estimated_cost'] ?? $service?->base_price ?? 0,
                'total_amount' => 0,
            ]);

            $order->updates()->create([
                'tenant_id' => $request->user()->tenant_id,
                'updated_by' => $request->user()->id,
                'from_status' => null,
                'to_status' => 'scheduled',
                'note' => 'Ordem de serviço criada.',
            ]);

            return $order;
        });

        return redirect()
            ->route('operations.index')
            ->with('status', "Ordem {$order->order_number} criada e adicionada à fila de operações.");
    }

    public function updateStatus(
        UpdateServiceOrderStatusRequest $request,
        ServiceOrder $serviceOrder,
    ): RedirectResponse {
        $serviceOrder = ServiceOrder::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->findOrFail($serviceOrder->id);
        $validated = $request->validated();

        if ($serviceOrder->status === $validated['status']) {
            return redirect()->route('operations.index');
        }

        if (! in_array($validated['status'], ServiceOrder::TRANSITIONS[$serviceOrder->status] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => 'Esta transição não é permitida. Confira o histórico e o status atual da ordem.',
            ]);
        }

        DB::transaction(function () use ($serviceOrder, $validated, $request): void {
            $previousStatus = $serviceOrder->status;
            $attributes = ['status' => $validated['status']];

            if ($validated['status'] === 'in_progress' && $serviceOrder->started_at === null) {
                $attributes['started_at'] = now();
            }

            if ($validated['status'] === 'completed') {
                $attributes['completed_at'] = now();
                $attributes['completion_notes'] = $validated['note'] ?? null;
            }

            $serviceOrder->update($attributes);
            $serviceOrder->updates()->create([
                'tenant_id' => $request->user()->tenant_id,
                'updated_by' => $request->user()->id,
                'from_status' => $previousStatus,
                'to_status' => $validated['status'],
                'note' => $validated['note'] ?? null,
            ]);
        });

        return redirect()
            ->route('operations.index')
            ->with('status', 'Status da ordem de serviço atualizado.');
    }
}
