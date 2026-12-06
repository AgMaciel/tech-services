@extends('components.layouts.app')

@section('title', $ticket->reference)

@section('body')
<div class="module-shell">
    @include('components.helpdesk.navigation')

    <main class="module-content module-content--narrow">
        <a class="back-link" href="{{ route('helpdesk.index') }}">← Voltar aos chamados</a>
        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif

        <section class="module-panel ticket-detail" aria-labelledby="ticket-title">
            <div class="ticket-detail__heading">
                <div>
                    <p class="eyebrow">{{ $ticket->reference }} · {{ $modules[$ticket->module] }}</p>
                    <h1 id="ticket-title">{{ $ticket->subject }}</h1>
                </div>
                <div class="ticket-detail__badges">
                    <span class="ticket-badge ticket-badge--{{ strtolower($ticket->severity) }}">{{ $ticket->severity }} · {{ $severities[$ticket->severity] }}</span>
                    <span class="ticket-badge ticket-badge--status">{{ $statuses[$ticket->status] }}</span>
                </div>
            </div>

            <dl class="ticket-facts">
                <div><dt>Tipo</dt><dd>{{ $types[$ticket->type] }}</dd></div>
                <div><dt>Ambiente</dt><dd>{{ $environments[$ticket->environment] }}</dd></div>
                <div><dt>Solicitante</dt><dd>{{ $ticket->creator->name }}</dd></div>
                <div><dt>Aberto em</dt><dd><time datetime="{{ $ticket->created_at->toAtomString() }}">{{ $ticket->created_at->format('d/m/Y H:i') }}</time></dd></div>
                @if ($ticket->endpoint)
                    <div><dt>Endpoint ou área</dt><dd>{{ $ticket->endpoint }}</dd></div>
                @endif
            </dl>

            <div class="ticket-description">
                <h2>Descrição</h2>
                <p>{{ $ticket->description }}</p>
            </div>
        </section>
    </main>
</div>
@endsection
