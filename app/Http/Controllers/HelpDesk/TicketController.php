<?php

namespace App\Http\Controllers\HelpDesk;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Ticket;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Ticket::class);

        $filters = $request->validate([
            'status' => ['nullable', 'string', Rule::in(array_keys(Ticket::STATUSES))],
            'module' => ['nullable', 'string', Rule::in(array_keys(Ticket::MODULES))],
        ]);

        $tickets = Ticket::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->with('creator')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['module'] ?? null, fn ($query, $module) => $query->where('module', $module))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('helpdesk.index', [
            'tickets' => $tickets,
            'statuses' => Ticket::STATUSES,
            'modules' => Ticket::MODULES,
            'types' => Ticket::TYPES,
            'severities' => Ticket::SEVERITIES,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Ticket::class);

        return view('helpdesk.create', [
            'types' => Ticket::TYPES,
            'severities' => Ticket::SEVERITIES,
            'modules' => Ticket::MODULES,
            'environments' => Ticket::ENVIRONMENTS,
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        Gate::authorize('create', Ticket::class);

        $ticket = new Ticket($request->validated());
        $ticket->tenant()->associate($request->user()->tenant);
        $ticket->creator()->associate($request->user());
        $ticket->save();

        return redirect()
            ->route('helpdesk.show', $ticket)
            ->with('status', 'Chamado aberto com sucesso.');
    }

    public function show(Request $request, int $ticket): View
    {
        $ticket = Ticket::query()
            ->where('tenant_id', $request->user()->tenant_id)
            ->with('creator')
            ->findOrFail($ticket);

        Gate::authorize('view', $ticket);

        return view('helpdesk.show', [
            'ticket' => $ticket,
            'types' => Ticket::TYPES,
            'severities' => Ticket::SEVERITIES,
            'modules' => Ticket::MODULES,
            'environments' => Ticket::ENVIRONMENTS,
            'statuses' => Ticket::STATUSES,
        ]);
    }
}
