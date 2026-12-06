@extends('components.layouts.app')

@section('title', 'Central de chamados')

@section('body')
<div class="module-shell">
    @include('components.helpdesk.navigation')

    <main class="module-content">
        <div class="module-heading">
            <div>
                <p class="eyebrow">HelpDesk · {{ auth()->user()->tenant->name }}</p>
                <h1>Central de chamados</h1>
                <p class="muted-copy">Acompanhe solicitações técnicas da sua empresa.</p>
            </div>
            <a class="button button--primary" href="{{ route('helpdesk.create') }}">Abrir chamado</a>
        </div>

        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif

        <section class="module-panel" aria-labelledby="ticket-list-title">
            <div class="panel-heading module-panel-heading">
                <div>
                    <h2 id="ticket-list-title">Chamados</h2>
                    <p>{{ $tickets->total() }} {{ $tickets->total() === 1 ? 'resultado' : 'resultados' }}</p>
                </div>
                <form class="ticket-filters" method="get" action="{{ route('helpdesk.index') }}">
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
                        <span class="sr-only">Filtrar por módulo</span>
                        <select name="module">
                            <option value="">Todos os módulos</option>
                            @foreach ($modules as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['module'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="button button--secondary" type="submit">Filtrar</button>
                </form>
            </div>

            @forelse ($tickets as $ticket)
                <article class="ticket-card">
                    <div class="ticket-card__main">
                        <div class="ticket-card__title-row">
                            <a class="ticket-reference" href="{{ route('helpdesk.show', $ticket) }}">{{ $ticket->reference }}</a>
                            <span class="ticket-badge ticket-badge--{{ strtolower($ticket->severity) }}">{{ $ticket->severity }} · {{ $severities[$ticket->severity] }}</span>
                            <span class="ticket-badge ticket-badge--status">{{ $statuses[$ticket->status] }}</span>
                        </div>
                        <h3><a href="{{ route('helpdesk.show', $ticket) }}">{{ $ticket->subject }}</a></h3>
                        <p class="ticket-card__summary">{{ \Illuminate\Support\Str::limit($ticket->description, 180) }}</p>
                        <div class="ticket-card__meta">
                            <span>{{ $modules[$ticket->module] }}</span>
                            <span>{{ $types[$ticket->type] }}</span>
                            <span>{{ $ticket->creator->name }}</span>
                            <time datetime="{{ $ticket->created_at->toAtomString() }}">{{ $ticket->created_at->format('d/m/Y H:i') }}</time>
                        </div>
                    </div>
                    <a class="ticket-card__action" href="{{ route('helpdesk.show', $ticket) }}">Ver chamado<span class="sr-only"> {{ $ticket->reference }}</span></a>
                </article>
            @empty
                <div class="empty-state">
                    <h3>Nenhum chamado encontrado</h3>
                    <p>Abra um chamado para registrar uma solicitação técnica ou ajuste os filtros.</p>
                    <a class="button button--primary" href="{{ route('helpdesk.create') }}">Abrir primeiro chamado</a>
                </div>
            @endforelse

            @if ($tickets->hasPages())
                <nav class="pagination-wrap" aria-label="Paginação de chamados">
                    {{ $tickets->links() }}
                </nav>
            @endif
        </section>
    </main>
</div>
@endsection
