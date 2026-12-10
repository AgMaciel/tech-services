@extends('components.layouts.app')

@section('title', 'CRM')

@section('body')
<div class="module-shell">
    @include('components.crm.navigation')

    <main class="module-content">
        <div class="module-heading">
            <div>
                <p class="eyebrow">CRM · {{ auth()->user()->tenant->name }}</p>
                <h1>Clientes</h1>
                <p class="muted-copy">Visão única de relacionamentos, oportunidades e interações.</p>
            </div>
            <a class="button button--primary" href="{{ route('crm.customers.create') }}">Novo cliente</a>
        </div>

        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif

        <section class="module-panel" aria-labelledby="customer-list-title">
            <div class="panel-heading module-panel-heading">
                <div>
                    <h2 id="customer-list-title">Carteira</h2>
                    <p>{{ $customers->total() }} {{ $customers->total() === 1 ? 'cliente' : 'clientes' }}</p>
                </div>
                <form class="ticket-filters" method="get" action="{{ route('crm.customers.index') }}">
                    <label>
                        <span class="sr-only">Buscar cliente</span>
                        <input name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nome ou documento">
                    </label>
                    <label>
                        <span class="sr-only">Filtrar por estágio</span>
                        <select name="stage">
                            <option value="">Todos os estágios</option>
                            @foreach ($stages as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['stage'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="button button--secondary" type="submit">Filtrar</button>
                </form>
            </div>

            @forelse ($customers as $customer)
                <article class="ticket-card">
                    <div class="ticket-card__main">
                        <div class="ticket-card__title-row">
                            <span class="ticket-reference">{{ $customer->code }}</span>
                            <span class="ticket-badge ticket-badge--status">{{ $stages[$customer->lifecycle_stage] }}</span>
                        </div>
                        <h3><a href="{{ route('crm.customers.show', $customer) }}">{{ $customer->name }}</a></h3>
                        <p class="ticket-card__summary">{{ $customer->trade_name ?: $customer->document_number }}</p>
                        <div class="ticket-card__meta">
                            <span>{{ $customer->document_number }}</span>
                            <span>{{ $customer->contacts_count }} contatos</span>
                            <span>{{ $customer->opportunities_count }} oportunidades</span>
                            <span>LTV R$ {{ number_format((float) $customer->ltv_calculated, 2, ',', '.') }}</span>
                        </div>
                    </div>
                    <a class="ticket-card__action" href="{{ route('crm.customers.show', $customer) }}">Ver visão 360</a>
                </article>
            @empty
                <div class="empty-state">
                    <h3>Nenhum cliente encontrado</h3>
                    <p>Cadastre o primeiro cliente ou ajuste os filtros da carteira.</p>
                    <a class="button button--primary" href="{{ route('crm.customers.create') }}">Novo cliente</a>
                </div>
            @endforelse

            @if ($customers->hasPages())
                <nav class="pagination-wrap" aria-label="Paginação de clientes">{{ $customers->links() }}</nav>
            @endif
        </section>
    </main>
</div>
@endsection
