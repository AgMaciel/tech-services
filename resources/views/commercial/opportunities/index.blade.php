@extends('components.layouts.app')

@section('title', 'Comercial')

@section('body')
<div class="module-shell">
    @include('components.crm.navigation')

    <main class="module-content">
        <div class="module-heading">
            <div>
                <p class="eyebrow">Comercial · {{ auth()->user()->tenant->name }}</p>
                <h1>Pipeline comercial</h1>
                <p class="muted-copy">Acompanhe oportunidades desde a qualificação até o fechamento.</p>
            </div>
        </div>

        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="form-errors" role="alert">
                <p>Não foi possível salvar as alterações:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="crm-summary" aria-label="Resumo do pipeline">
            <article><span>Oportunidades abertas</span><strong>{{ $summary['open_count'] }}</strong></article>
            <article><span>Valor em aberto</span><strong>R$ {{ number_format((float) $summary['open_value'], 2, ',', '.') }}</strong></article>
            <article><span>Vendas ganhas</span><strong>R$ {{ number_format((float) $summary['won_value'], 2, ',', '.') }}</strong></article>
            <article><span>Oportunidades listadas</span><strong>{{ $opportunities->total() }}</strong></article>
        </section>

        <section class="module-panel" aria-labelledby="opportunity-list-title">
            <div class="panel-heading module-panel-heading">
                <div>
                    <h2 id="opportunity-list-title">Oportunidades</h2>
                    <p>Atualize a etapa e registre o motivo quando uma venda for perdida.</p>
                </div>
                <form class="ticket-filters" method="get" action="{{ route('commercial.index') }}">
                    <label>
                        <span class="sr-only">Buscar oportunidade ou cliente</span>
                        <input name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Oportunidade ou cliente">
                    </label>
                    <label>
                        <span class="sr-only">Filtrar por etapa</span>
                        <select name="stage">
                            <option value="">Todas as etapas</option>
                            @foreach ($stages as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['stage'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="button button--secondary" type="submit">Filtrar</button>
                </form>
            </div>

            @forelse ($opportunities as $opportunity)
                <article class="crm-record crm-record--opportunity">
                    <strong>{{ $opportunity->title }}</strong>
                    <span class="ticket-badge ticket-badge--status">{{ $stages[$opportunity->pipeline_stage] }}</span>
                    <span>
                        <a class="back-link" href="{{ route('crm.customers.show', $opportunity->customer) }}">{{ $opportunity->customer->name }}</a>
                        · R$ {{ number_format((float) $opportunity->estimated_value, 2, ',', '.') }}
                        · {{ $opportunity->probability_percentage }}%
                    </span>
                    <span>
                        Responsável: {{ $opportunity->assignee?->name ?? 'Não atribuído' }}
                        @if ($opportunity->expected_close_date)
                            · Fechamento previsto para {{ $opportunity->expected_close_date->format('d/m/Y') }}
                        @endif
                    </span>
                    @if ($opportunity->loss_reason)
                        <span>Motivo da perda: {{ $opportunity->loss_reason }}</span>
                    @endif
                    <form class="commercial-stage-form" method="post" action="{{ route('commercial.opportunities.update', $opportunity) }}">
                        @csrf
                        @method('patch')
                        <div class="form-field">
                            <label for="stage-{{ $opportunity->id }}">Etapa</label>
                            <select id="stage-{{ $opportunity->id }}" name="pipeline_stage" required>
                                @foreach ($stages as $value => $label)
                                    <option value="{{ $value }}" @selected($opportunity->pipeline_stage === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-field">
                            <label for="loss-reason-{{ $opportunity->id }}">Motivo da perda</label>
                            <input id="loss-reason-{{ $opportunity->id }}" name="loss_reason" value="{{ $opportunity->loss_reason }}" maxlength="255">
                        </div>
                        <button class="button button--secondary" type="submit">Atualizar etapa</button>
                    </form>
                </article>
            @empty
                <div class="empty-state">
                    <h3>Nenhuma oportunidade encontrada</h3>
                    <p>Cadastre uma oportunidade para iniciar o pipeline comercial.</p>
                </div>
            @endforelse

            @if ($opportunities->hasPages())
                <nav class="pagination-wrap" aria-label="Paginação de oportunidades">{{ $opportunities->links() }}</nav>
            @endif
        </section>

        <section class="module-panel crm-section" aria-labelledby="new-opportunity-title">
            <h2 id="new-opportunity-title">Nova oportunidade</h2>
            @if ($customers->isEmpty())
                <p class="muted-copy">Cadastre um cliente no CRM antes de criar uma oportunidade.</p>
                <a class="button button--primary" href="{{ route('crm.customers.create') }}">Cadastrar cliente</a>
            @else
                <form method="post" action="{{ route('commercial.opportunities.store') }}" class="crm-inline-form">
                    @csrf
                    <div class="form-field">
                        <label for="opportunity-customer">Cliente</label>
                        <select id="opportunity-customer" name="customer_id" required>
                            <option value="">Selecione um cliente</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="opportunity-title">Título</label>
                        <input id="opportunity-title" name="title" value="{{ old('title') }}" maxlength="255" required>
                    </div>
                    <div class="form-field">
                        <label for="opportunity-stage">Etapa</label>
                        <select id="opportunity-stage" name="pipeline_stage" required>
                            @foreach ($stages as $value => $label)
                                <option value="{{ $value }}" @selected(old('pipeline_stage', 'qualification') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="opportunity-value">Valor estimado</label>
                        <input id="opportunity-value" name="estimated_value" type="number" min="0" step="0.01" value="{{ old('estimated_value', '0.00') }}" required>
                    </div>
                    <div class="form-field">
                        <label for="opportunity-probability">Probabilidade (%)</label>
                        <input id="opportunity-probability" name="probability_percentage" type="number" min="0" max="100" value="{{ old('probability_percentage', 20) }}" required>
                    </div>
                    <div class="form-field">
                        <label for="opportunity-close-date">Fechamento previsto</label>
                        <input id="opportunity-close-date" name="expected_close_date" type="date" value="{{ old('expected_close_date') }}">
                    </div>
                    <div class="form-field">
                        <label for="opportunity-assignee">Responsável</label>
                        <select id="opportunity-assignee" name="assigned_user_id">
                            <option value="">Não atribuído</option>
                            @foreach ($assignees as $assignee)
                                <option value="{{ $assignee->id }}" @selected(old('assigned_user_id') == $assignee->id)>{{ $assignee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="opportunity-loss-reason">Motivo da perda</label>
                        <input id="opportunity-loss-reason" name="loss_reason" value="{{ old('loss_reason') }}" maxlength="255">
                    </div>
                    <button class="button button--primary" type="submit">Criar oportunidade</button>
                </form>
            @endif
        </section>
    </main>
</div>
@endsection
