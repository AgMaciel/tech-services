@extends('components.layouts.app')

@section('title', 'Operações')

@section('body')
<div class="module-shell">
    @include('components.operations.navigation')

    <main class="module-content">
        <div class="module-heading">
            <div>
                <p class="eyebrow">Operações · {{ auth()->user()->tenant->name }}</p>
                <h1>Despacho e acompanhamento</h1>
                <p class="muted-copy">Acompanhe agenda, técnicos, prazos e andamento das ordens de serviço.</p>
            </div>
            <a class="button button--primary" href="{{ route('services.index') }}">Nova ordem de serviço</a>
        </div>

        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="form-errors" role="alert">
                <p>Não foi possível atualizar a ordem:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="crm-summary" aria-label="Resumo de operações">
            <article><span>Ordens ativas</span><strong>{{ $summary['active'] }}</strong></article>
            <article><span>Agendadas para hoje</span><strong>{{ $summary['scheduled_today'] }}</strong></article>
            <article><span>Sem técnico atribuído</span><strong>{{ $summary['unassigned'] }}</strong></article>
            <article><span>Com prazo vencido</span><strong>{{ $summary['overdue'] }}</strong></article>
        </section>

        <section class="module-panel" aria-labelledby="operations-queue-title">
            <div class="panel-heading module-panel-heading">
                <div>
                    <h2 id="operations-queue-title">Fila de ordens</h2>
                    <p>{{ $orders->total() }} ordens encontradas</p>
                </div>
                <form class="ticket-filters" method="get" action="{{ route('operations.index') }}">
                    <label>
                        <span class="sr-only">Buscar ordem ou cliente</span>
                        <input name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Número, serviço ou cliente">
                    </label>
                    <label>
                        <span class="sr-only">Filtrar por status</span>
                        <select name="status">
                            <option value="">Todos os status</option>
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="sr-only">Filtrar por data agendada</span>
                        <input name="date" type="date" value="{{ $filters['date'] ?? '' }}">
                    </label>
                    <label>
                        <span class="sr-only">Filtrar por técnico</span>
                        <select name="assigned_to">
                            <option value="">Todos os técnicos</option>
                            @foreach ($assignees as $assignee)
                                <option value="{{ $assignee->id }}" @selected(($filters['assigned_to'] ?? '') == $assignee->id)>{{ $assignee->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="button button--secondary" type="submit">Filtrar</button>
                </form>
            </div>

            @forelse ($orders as $order)
                <article class="operations-order">
                    <div class="operations-order__heading">
                        <div>
                            <span class="ticket-reference">{{ $order->order_number }}</span>
                            <h3>{{ $order->title }}</h3>
                            <p>
                                <a class="back-link" href="{{ route('crm.customers.show', $order->customer) }}">{{ $order->customer->name }}</a>
                                @if ($order->service)
                                    · {{ $order->service->category }} / {{ $order->service->name }}
                                @endif
                            </p>
                        </div>
                        <span class="ticket-badge ticket-badge--status">{{ $statuses[$order->status] }}</span>
                    </div>
                    <dl class="operations-order__facts">
                        <div><dt>Prioridade</dt><dd>{{ $priorities[$order->priority] }}</dd></div>
                        <div><dt>Técnico</dt><dd>{{ $order->assignee?->name ?? 'Não atribuído' }}</dd></div>
                        <div><dt>Agendada</dt><dd>{{ $order->scheduled_at?->format('d/m/Y H:i') ?? 'Sem agendamento' }}</dd></div>
                        <div><dt>Prazo</dt><dd>{{ $order->due_at?->format('d/m/Y H:i') ?? 'Sem prazo definido' }}</dd></div>
                        <div><dt>Estimativa</dt><dd>R$ {{ number_format((float) $order->estimated_cost, 2, ',', '.') }}</dd></div>
                    </dl>
                    @if ($order->description)
                        <p class="operations-order__description">{{ $order->description }}</p>
                    @endif

                    @if (count($transitions[$order->status] ?? []) > 0)
                        <form class="operations-status-form" method="post" action="{{ route('operations.orders.status', $order) }}">
                            @csrf
                            @method('patch')
                            <div class="form-field">
                                <label for="status-{{ $order->id }}">Próximo status</label>
                                <select id="status-{{ $order->id }}" name="status" required>
                                    @foreach ($transitions[$order->status] as $nextStatus)
                                        <option value="{{ $nextStatus }}">{{ $statuses[$nextStatus] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-field operations-status-form__note">
                                <label for="note-{{ $order->id }}">Observação (obrigatória ao cancelar)</label>
                                <input id="note-{{ $order->id }}" name="note" maxlength="5000">
                            </div>
                            <button class="button button--secondary" type="submit">Atualizar ordem</button>
                        </form>
                    @else
                        <p class="operations-order__terminal">Esta ordem foi {{ $order->status === 'completed' ? 'concluída' : 'cancelada' }} e não aceita novas transições.</p>
                    @endif

                    @if ($order->updates->isNotEmpty())
                        <details class="operations-history">
                            <summary>Histórico da ordem ({{ $order->updates->count() }})</summary>
                            @foreach ($order->updates->sortByDesc('created_at') as $update)
                                <p>
                                    <strong>{{ $update->to_status ? $statuses[$update->to_status] : 'Criada' }}</strong>
                                    · {{ $update->user?->name ?? 'Sistema' }}
                                    · {{ $update->created_at?->format('d/m/Y H:i') }}
                                    @if ($update->note) — {{ $update->note }} @endif
                                </p>
                            @endforeach
                        </details>
                    @endif
                </article>
            @empty
                <div class="empty-state">
                    <h3>Nenhuma ordem nesta fila</h3>
                    <p>Abra uma ordem em Serviços ou ajuste os filtros.</p>
                    <a class="button button--primary" href="{{ route('services.index') }}">Ir para Serviços</a>
                </div>
            @endforelse

            @if ($orders->hasPages())
                <nav class="pagination-wrap" aria-label="Paginação da fila de operações">{{ $orders->links() }}</nav>
            @endif
        </section>
    </main>
</div>
@endsection
