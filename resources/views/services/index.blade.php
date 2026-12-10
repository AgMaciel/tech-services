@extends('components.layouts.app')

@section('title', 'Serviços')

@section('body')
<div class="module-shell">
    @include('components.operations.navigation')

    <main class="module-content">
        <div class="module-heading">
            <div>
                <p class="eyebrow">Serviços · {{ auth()->user()->tenant->name }}</p>
                <h1>Catálogo de serviços</h1>
                <p class="muted-copy">Configure serviços, preços e duração; abra uma ordem para a equipe de operações.</p>
            </div>
            <a class="button button--primary" href="{{ route('operations.index') }}">Abrir operações</a>
        </div>

        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <div class="form-errors" role="alert">
                <p>Não foi possível salvar:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="crm-summary" aria-label="Resumo de serviços">
            <article><span>Serviços ativos</span><strong>{{ $summary['active_services'] }}</strong></article>
            <article><span>Ordens em andamento</span><strong>{{ $summary['open_orders'] }}</strong></article>
        </section>

        <section class="module-panel service-order-create" aria-labelledby="new-order-title">
            <div class="panel-heading module-panel-heading">
                <div>
                    <h2 id="new-order-title">Abrir ordem de serviço</h2>
                    <p>A ordem será encaminhada para a fila compartilhada de Operações.</p>
                </div>
            </div>
            @if ($customers->isEmpty())
                <p class="muted-copy">Cadastre um cliente no CRM antes de abrir uma ordem.</p>
                <a class="button button--primary" href="{{ route('crm.customers.create') }}">Cadastrar cliente</a>
            @else
                <form method="post" action="{{ route('services.orders.store') }}" class="service-order-form">
                    @csrf
                    <div class="form-field">
                        <label for="order-customer">Cliente</label>
                        <select id="order-customer" name="customer_id" required>
                            <option value="">Selecione um cliente</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="order-service">Serviço do catálogo</label>
                        <select id="order-service" name="service_id">
                            <option value="">Outro serviço / descrição livre</option>
                            @foreach ($activeServices as $service)
                                <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                                    {{ $service->category }} · {{ $service->name }} ·
                                    {{ $service->base_price === null ? 'Preço a definir' : 'R$ '.number_format((float) $service->base_price, 2, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="order-title">Título da ordem</label>
                        <input id="order-title" name="title" value="{{ old('title') }}" maxlength="255" required>
                    </div>
                    <div class="form-field">
                        <label for="order-assignee">Técnico responsável</label>
                        <select id="order-assignee" name="assigned_to">
                            <option value="">A definir</option>
                            @foreach ($assignees as $assignee)
                                <option value="{{ $assignee->id }}" @selected(old('assigned_to') == $assignee->id)>{{ $assignee->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="order-priority">Prioridade</label>
                        <select id="order-priority" name="priority" required>
                            @foreach (\App\Models\ServiceOrder::PRIORITIES as $value => $label)
                                <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field">
                        <label for="order-scheduled">Agendada para</label>
                        <input id="order-scheduled" name="scheduled_at" type="datetime-local" value="{{ old('scheduled_at') }}">
                    </div>
                    <div class="form-field">
                        <label for="order-due">Prazo</label>
                        <input id="order-due" name="due_at" type="datetime-local" value="{{ old('due_at') }}">
                    </div>
                    <div class="form-field">
                        <label for="order-cost">Custo estimado (R$)</label>
                        <input id="order-cost" name="estimated_cost" type="number" min="0" step="0.01" value="{{ old('estimated_cost', '0.00') }}">
                    </div>
                    <div class="form-field service-order-form__wide">
                        <label for="order-description">Descrição e escopo</label>
                        <textarea id="order-description" name="description" rows="3" maxlength="5000">{{ old('description') }}</textarea>
                    </div>
                    <div class="service-order-form__actions">
                        <button class="button button--primary" type="submit">Criar ordem de serviço</button>
                    </div>
                </form>
            @endif
        </section>

        <section class="module-panel service-catalog-panel" aria-labelledby="catalog-title">
            <div class="panel-heading module-panel-heading">
                <div>
                    <h2 id="catalog-title">Serviços cadastrados</h2>
                    <p>{{ $catalog->total() }} serviços no catálogo deste tenant.</p>
                </div>
                <form class="ticket-filters" method="get" action="{{ route('services.index') }}">
                    <label>
                        <span class="sr-only">Buscar serviço</span>
                        <input name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nome, código ou categoria">
                    </label>
                    <label>
                        <span class="sr-only">Filtrar por categoria</span>
                        <select name="category">
                            <option value="">Todas as categorias</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span class="sr-only">Filtrar por situação</span>
                        <select name="active">
                            <option value="">Ativos e inativos</option>
                            <option value="1" @selected(($filters['active'] ?? '') === '1')>Ativos</option>
                            <option value="0" @selected(($filters['active'] ?? '') === '0')>Inativos</option>
                        </select>
                    </label>
                    <button class="button button--secondary" type="submit">Filtrar</button>
                </form>
            </div>

            @forelse ($catalog as $service)
                <details class="service-catalog-item">
                    <summary>
                        <span>
                            <strong>{{ $service->name }}</strong>
                            <small>{{ $service->category }} · {{ $service->code }} · {{ $service->is_active ? 'Ativo' : 'Inativo' }}</small>
                        </span>
                        <span>{{ $service->base_price === null ? 'Preço a definir' : 'R$ '.number_format((float) $service->base_price, 2, ',', '.') }}</span>
                    </summary>
                    <form method="post" action="{{ route('services.catalog.update', $service) }}" class="service-catalog-editor">
                        @csrf
                        @method('patch')
                        <div class="form-field">
                            <label for="service-code-{{ $service->id }}">Código</label>
                            <input id="service-code-{{ $service->id }}" name="code" value="{{ $service->code }}" maxlength="40" required>
                        </div>
                        <div class="form-field">
                            <label for="service-category-{{ $service->id }}">Categoria</label>
                            <input id="service-category-{{ $service->id }}" name="category" value="{{ $service->category }}" maxlength="80" required>
                        </div>
                        <div class="form-field">
                            <label for="service-name-{{ $service->id }}">Nome</label>
                            <input id="service-name-{{ $service->id }}" name="name" value="{{ $service->name }}" maxlength="255" required>
                        </div>
                        <div class="form-field">
                            <label for="service-price-{{ $service->id }}">Preço base (R$)</label>
                            <input id="service-price-{{ $service->id }}" name="base_price" type="number" min="0" step="0.01" value="{{ $service->base_price }}" required>
                        </div>
                        <div class="form-field">
                            <label for="service-duration-{{ $service->id }}">Duração estimada (minutos)</label>
                            <input id="service-duration-{{ $service->id }}" name="estimated_duration_minutes" type="number" min="1" value="{{ $service->estimated_duration_minutes }}">
                        </div>
                        <div class="form-field service-catalog-editor__wide">
                            <label for="service-description-{{ $service->id }}">Descrição</label>
                            <textarea id="service-description-{{ $service->id }}" name="description" rows="2" maxlength="5000">{{ $service->description }}</textarea>
                        </div>
                        <label class="checkbox-field service-catalog-editor__wide">
                            <input type="hidden" name="is_active" value="0">
                            <input name="is_active" type="checkbox" value="1" @checked($service->is_active)>
                            Serviço disponível para novas ordens
                        </label>
                        <button class="button button--secondary" type="submit">Salvar alterações</button>
                    </form>
                </details>
            @empty
                <div class="empty-state">
                    <h3>Nenhum serviço encontrado</h3>
                    <p>Adicione um serviço ao catálogo ou ajuste os filtros.</p>
                </div>
            @endforelse

            @if ($catalog->hasPages())
                <nav class="pagination-wrap" aria-label="Paginação do catálogo">{{ $catalog->links() }}</nav>
            @endif
        </section>

        <section class="module-panel service-catalog-panel" aria-labelledby="add-service-title">
            <div class="panel-heading module-panel-heading">
                <div>
                    <h2 id="add-service-title">Adicionar serviço ao catálogo</h2>
                    <p>Preços e durações são definidos por cada empresa; o catálogo inicial não fixa esses valores.</p>
                </div>
            </div>
            <form method="post" action="{{ route('services.catalog.store') }}" class="service-catalog-editor">
                @csrf
                <div class="form-field">
                    <label for="new-service-code">Código</label>
                    <input id="new-service-code" name="code" value="{{ old('code') }}" maxlength="40" required>
                </div>
                <div class="form-field">
                    <label for="new-service-category">Categoria</label>
                    <input id="new-service-category" name="category" value="{{ old('category') }}" maxlength="80" required>
                </div>
                <div class="form-field">
                    <label for="new-service-name">Nome</label>
                    <input id="new-service-name" name="name" value="{{ old('name') }}" maxlength="255" required>
                </div>
                <div class="form-field">
                    <label for="new-service-price">Preço base (R$)</label>
                    <input id="new-service-price" name="base_price" type="number" min="0" step="0.01" value="{{ old('base_price') }}">
                </div>
                <div class="form-field">
                    <label for="new-service-duration">Duração estimada (minutos)</label>
                    <input id="new-service-duration" name="estimated_duration_minutes" type="number" min="1" value="{{ old('estimated_duration_minutes') }}">
                </div>
                <div class="form-field service-catalog-editor__wide">
                    <label for="new-service-description">Descrição</label>
                    <textarea id="new-service-description" name="description" rows="2" maxlength="5000">{{ old('description') }}</textarea>
                </div>
                <label class="checkbox-field service-catalog-editor__wide">
                    <input type="hidden" name="is_active" value="0">
                    <input name="is_active" type="checkbox" value="1" checked>
                    Serviço disponível para novas ordens
                </label>
                <button class="button button--primary" type="submit">Adicionar ao catálogo</button>
            </form>
        </section>
    </main>
</div>
@endsection
