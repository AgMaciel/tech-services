@extends('components.layouts.app')

@section('title', 'Painel operacional')

@section('body')
<div class="app-shell" id="painel">
    <button class="sidebar-scrim" type="button" aria-label="Fechar menu" data-sidebar-close hidden></button>

    <aside class="sidebar" id="main-navigation" aria-label="Navegação principal">
        <a class="brand" href="#painel" aria-label="Tech Services, início">
            <span class="brand__mark" aria-hidden="true">TS</span>
            <span class="brand__name">Tech Services</span>
        </a>

        <button class="tenant-switcher" type="button" aria-label="Empresa ativa: {{ auth()->user()->tenant->name }}">
            <span class="tenant-switcher__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->tenant->name, 0, 1)) }}</span>
            <span class="tenant-switcher__copy">
                <span class="tenant-switcher__caption">Empresa ativa</span>
                <span class="tenant-switcher__name">{{ auth()->user()->tenant->name }}</span>
            </span>
            <svg class="tenant-switcher__chevron" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m6 8 4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>

        <nav class="sidebar__nav">
            <p class="sidebar__section-label">Principal</p>
            <a class="nav-item nav-item--active" href="#painel" aria-current="page">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="1.7"/></svg>
                <span>Painel</span>
            </a>

            <p class="sidebar__section-label">Relacionamento</p>
            <a class="nav-item" href="{{ route('crm.customers.index') }}" @if (request()->routeIs('crm.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 11.5a7.5 7.5 0 0 1-7.5 7.5H6l-2.5 2v-5.3A7.5 7.5 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg><span>CRM</span></a>
            <a class="nav-item" href="{{ route('commercial.index') }}" @if (request()->routeIs('commercial.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7.5h16M6.5 4v3.5M17.5 4v3.5M5 5h14a1 1 0 0 1 1 1v14H4V6a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 11h3v3H8z" stroke="currentColor" stroke-width="1.5"/></svg><span>Comercial</span></a>

            <p class="sidebar__section-label">Operação</p>
            <a class="nav-item" href="{{ route('operations.index') }}" @if (request()->routeIs('operations.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19.5h16M6 16l3.5-4 3 2 5.5-7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="6" cy="16" r="1" fill="currentColor"/><circle cx="9.5" cy="12" r="1" fill="currentColor"/><circle cx="12.5" cy="14" r="1" fill="currentColor"/><circle cx="18" cy="7" r="1" fill="currentColor"/></svg><span>Operações</span></a>
            <a class="nav-item" href="{{ route('services.index') }}" @if (request()->routeIs('services.*')) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none"><path d="M3.5 7.5h17v12h-17zM7 7.5V5h10v2.5M8 12h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Serviços</span></a>
            <a class="nav-item" href="{{ route('helpdesk.index') }}"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5v-15Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M4 18a2 2 0 0 1 2-2h14" stroke="currentColor" stroke-width="1.7"/></svg><span>HelpDesk</span></a>

            <p class="sidebar__section-label">Financeiro</p>
            <span class="nav-item nav-item--unavailable" aria-disabled="true"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6.5h16v13H4zM7 3.5v3M17 3.5v3M7 11h3M14 11h3M7 15h3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Financeiro</span></span>

            <p class="sidebar__section-label">Sistema</p>
            <span class="nav-item nav-item--unavailable" aria-disabled="true"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Notificações</span></span>
            <span class="nav-item nav-item--unavailable" aria-disabled="true"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 19.5h16M6 16V9M12 16V5M18 16v-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg><span>Relatórios</span></span>
            <span class="nav-item nav-item--unavailable" aria-disabled="true"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/><path d="m19.4 15 .1.1 1.4 1.1-1.5 2.6-1.7-.7a8 8 0 0 1-1.6.9l-.3 1.8h-3l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.7-1.5-2.6 1.4-1.1a7 7 0 0 1 0-1.9l-1.4-1.1 1.5-2.6 1.7.7a8 8 0 0 1 1.6-.9l.3-1.8h3l.3 1.8a8 8 0 0 1 1.6.9l1.7-.7 1.5 2.6-1.4 1.1a7 7 0 0 1 0 1.8Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg><span>Segurança</span></span>
        </nav>

        <div class="sidebar__footer">
            <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="user-copy"><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->tenant->name }}</span></span>
            <button class="icon-button user-menu-button" type="button" aria-label="Opções da conta de {{ auth()->user()->name }}" disabled>
                <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="4" cy="10" r="1" fill="currentColor"/><circle cx="10" cy="10" r="1" fill="currentColor"/><circle cx="16" cy="10" r="1" fill="currentColor"/></svg>
            </button>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="topbar__leading">
                <button class="icon-button menu-toggle" type="button" aria-label="Abrir menu" aria-controls="main-navigation" aria-expanded="false" data-sidebar-toggle>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
                <div class="mobile-brand" aria-label="Tech Services">
                    <span class="mobile-brand__mark" aria-hidden="true">TS</span>
                    <strong>Tech Services</strong>
                </div>
                <nav class="breadcrumbs" aria-label="Trilha de navegação">
                    <span>Painel</span><svg viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m6 3 5 5-5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg><strong>Visão geral</strong>
                </nav>
            </div>
            <div class="topbar__actions">
                <label class="global-search">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.8" stroke="currentColor" stroke-width="1.5"/><path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    <span class="sr-only">Buscar ordens de serviço e atividades</span>
                    <input type="search" placeholder="Buscar..." autocomplete="off" data-dashboard-search>
                    <kbd aria-hidden="true">Ctrl K</kbd>
                </label>
                <a class="button button--primary button--new-ticket" href="{{ route('helpdesk.create') }}">
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    <span>Novo chamado</span>
                </a>
                <button class="icon-button notification-button" type="button" aria-label="Notificações, 3 não lidas" disabled>
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span class="notification-button__count" aria-hidden="true">3</span>
                </button>
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="button button--secondary topbar__logout" type="submit" aria-label="Sair da conta">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M8 3.5H4.5v13H8M11.5 6.5 15 10l-3.5 3.5M7 10h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Sair</span>
                    </button>
                </form>
            </div>
        </header>

        <div class="page-content">
            <section class="page-heading" aria-labelledby="page-title">
                <div>
                    <div class="page-heading__eyebrow"><span class="environment-dot" aria-hidden="true"></span>{{ auth()->user()->tenant->name }} · Dados demonstrativos</div>
                    <h1 id="page-title">Painel operacional</h1>
                    <p>Chamados, ordens de serviço e financeiro de <strong>{{ auth()->user()->tenant->name }}</strong> em um só lugar.</p>
                </div>
                <div class="page-heading__actions">
                    <button class="button button--secondary period-button" type="button" disabled>
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><rect x="3" y="4.5" width="14" height="12.5" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M6.5 3v3M13.5 3v3M3 8h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        Últimos 30 dias
                    </button>
                    <button class="button button--secondary" type="button" data-export>
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 3v9m0 0 3.5-3.5M10 12 6.5 8.5M4 13v3.5h12V13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Exportar</span>
                    </button>
                </div>
            </section>

            <div class="mobile-periods" aria-label="Período do painel">
                <button class="mobile-period mobile-period--active" type="button">30 dias</button>
                <button class="mobile-period" type="button">7 dias</button>
                <button class="mobile-period" type="button">Hoje</button>
                <button class="mobile-period" type="button">Personalizar</button>
            </div>

            <section class="metrics-grid" aria-label="Indicadores dos últimos 30 dias">
                @foreach ($metrics as $metric)
                    <x-dashboard.metric-card :metric="$metric" />
                @endforeach
            </section>

            <div class="dashboard-grid">
                <section class="panel chart-panel" aria-labelledby="chart-title">
                    <div class="panel-heading">
                        <div>
                            <h2 id="chart-title">Chamados por dia</h2>
                            <p>Abertos e resolvidos nos últimos 14 dias</p>
                        </div>
                        <div class="chart-legend" aria-label="Legenda">
                            <span><i class="legend-dot legend-dot--opened" aria-hidden="true"></i>Abertos</span>
                            <span><i class="legend-dot legend-dot--resolved" aria-hidden="true"></i>Resolvidos</span>
                        </div>
                    </div>
                    <p class="sr-only">Gráfico de barras com chamados abertos e resolvidos por dia. Os dados apresentados são demonstrativos.</p>
                    <div class="chart" role="img" aria-label="Chamados abertos e resolvidos por dia, de 03 a 16 de novembro">
                        <div class="chart__grid" aria-hidden="true"><span>80</span><span>60</span><span>40</span><span>20</span><span>0</span></div>
                        <div class="chart__plot" aria-hidden="true">
                            @foreach ($chart as $index => $day)
                                <div class="chart-day{{ $index < 7 ? ' chart-day--older' : '' }}">
                                    <div class="chart-day__bars">
                                        <span class="chart-bar chart-bar--opened" style="--bar-height: {{ $day['opened'] }}%"></span>
                                        <span class="chart-bar chart-bar--resolved" style="--bar-height: {{ $day['resolved'] }}%"></span>
                                    </div>
                                    <span class="chart-day__label">{{ $day['day'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <section class="panel activity-panel" aria-labelledby="activity-title">
                    <div class="panel-heading">
                        <div>
                            <h2 id="activity-title">Atividade recente</h2>
                            <p>Atualizações dos módulos</p>
                        </div>
                        <button class="text-action" type="button" disabled>Ver todas</button>
                    </div>
                    <ol class="activity-list">
                        @foreach ($activities as $activity)
                            <li class="activity-item" data-searchable>
                                <span class="activity-item__marker activity-item__marker--{{ $activity['tone'] }}" aria-hidden="true"></span>
                                <div class="activity-item__content">
                                    <p>{{ $activity['title'] }}</p>
                                    <span>{{ $activity['module'] }} <span aria-hidden="true">·</span> {{ $activity['time'] }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>

            <div class="dashboard-grid dashboard-grid--lower">
                <section class="panel orders-panel" aria-labelledby="orders-title">
                    <div class="panel-heading">
                        <div>
                            <h2 id="orders-title">Ordens de serviço recentes</h2>
                            <p>Acompanhe execução, responsáveis e prazos</p>
                        </div>
                        <button class="text-action" type="button" disabled>Ver todas</button>
                    </div>
                    <div class="table-wrap">
                        <table class="orders-table" data-orders-table>
                            <caption class="sr-only">Ordens de serviço recentes da Alfa Climatização</caption>
                            <thead>
                                <tr>
                                    <th scope="col">OS</th>
                                    <th scope="col">Cliente</th>
                                    <th scope="col">Serviço</th>
                                    <th scope="col">Técnico</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Prazo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($serviceOrders as $order)
                                    <tr data-searchable>
                                        <td data-label="OS"><strong class="order-number">{{ $order['number'] }}</strong></td>
                                        <td data-label="Cliente">{{ $order['customer'] }}</td>
                                        <td data-label="Serviço">{{ $order['service'] }}</td>
                                        <td data-label="Técnico">{{ $order['technician'] }}</td>
                                        <td data-label="Status"><x-dashboard.status-badge :label="$order['status']" :tone="$order['tone']" /></td>
                                        <td data-label="Prazo" class="order-deadline">{{ $order['deadline'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <p class="empty-search" data-empty-search hidden>Nenhuma ordem de serviço corresponde à busca.</p>
                    </div>
                </section>

                <section class="panel schedule-panel" aria-labelledby="schedule-title">
                    <div class="panel-heading">
                        <div>
                            <h2 id="schedule-title">Agenda dos técnicos</h2>
                            <p>Hoje, 17 de novembro</p>
                        </div>
                        <span class="schedule-today">Hoje</span>
                    </div>
                    <ol class="schedule-list">
                        @foreach ($appointments as $appointment)
                            <li class="schedule-item">
                                <time>{{ $appointment['time'] }}</time>
                                <span class="schedule-item__line" aria-hidden="true"></span>
                                <span class="schedule-item__details"><strong>{{ $appointment['technician'] }}</strong><span>{{ $appointment['customer'] }}</span></span>
                            </li>
                        @endforeach
                    </ol>
                </section>
            </div>
            <p class="search-announcement sr-only" aria-live="polite" data-search-announcement></p>
        </div>
    </main>

    <nav class="mobile-nav" aria-label="Navegação móvel">
        <a class="mobile-nav__item mobile-nav__item--active" href="#painel" aria-current="page">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="3.5" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.7"/><rect x="3.5" y="13.5" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.7"/><rect x="13.5" y="13.5" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.7"/></svg>
            <span>Painel</span>
        </a>
        <a class="mobile-nav__item" href="{{ route('helpdesk.index') }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5v-15Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M4 18a2 2 0 0 1 2-2h14" stroke="currentColor" stroke-width="1.7"/></svg>
            <span>Chamados</span>
        </a>
        <a class="mobile-nav__item" href="{{ route('operations.index') }}">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M9 7h6M9 11h6M9 15h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <span>Operações</span>
        </a>
        <span class="mobile-nav__item">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v18M16.5 7.5c-.8-1.4-2.3-2-4.3-2-2.4 0-4.2 1.2-4.2 3.1 0 4.4 8.8 2 8.8 6.8 0 2-1.9 3.6-4.8 3.6-2.2 0-4-.8-5-2.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            <span>Financeiro</span>
        </span>
        <span class="mobile-nav__item">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="5" cy="12" r="1" fill="currentColor"/><circle cx="12" cy="12" r="1" fill="currentColor"/><circle cx="19" cy="12" r="1" fill="currentColor"/></svg>
            <span>Mais</span>
        </span>
    </nav>
</div>
@endsection
