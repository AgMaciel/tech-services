<header class="module-header">
    <a class="module-brand" href="{{ route('dashboard') }}" aria-label="Tech Services, painel">
        <span class="brand__mark" aria-hidden="true">TS</span>
        <span>Tech Services</span>
    </a>
    <nav class="module-nav" aria-label="Navegação de relacionamento">
        <a href="{{ route('dashboard') }}">Painel</a>
        <a href="{{ route('crm.customers.index') }}" @if (request()->routeIs('crm.*')) aria-current="page" @endif>CRM</a>
        <a href="{{ route('commercial.index') }}" @if (request()->routeIs('commercial.*')) aria-current="page" @endif>Comercial</a>
        <a href="{{ route('helpdesk.index') }}">HelpDesk</a>
    </nav>
    <div class="module-account">
        <span>{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button class="button button--secondary" type="submit">Sair</button>
        </form>
    </div>
</header>
