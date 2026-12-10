@extends('components.layouts.app')

@section('title', $customer->name)

@section('body')
<div class="module-shell">
    @include('components.crm.navigation')

    <main class="module-content">
        <a class="back-link" href="{{ route('crm.customers.index') }}">← Voltar aos clientes</a>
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

        <div class="module-heading crm-heading">
            <div>
                <p class="eyebrow">{{ $customer->code }} · {{ $stages[$customer->lifecycle_stage] }}</p>
                <h1>{{ $customer->name }}</h1>
                <p class="muted-copy">{{ $customer->trade_name ?: $customer->document_number }}</p>
            </div>
            <div class="crm-heading__metrics">
                <span><strong>{{ $customer->relationship_score }}</strong>Relacionamento</span>
                <span><strong>R$ {{ number_format((float) $customer->ltv_calculated, 2, ',', '.') }}</strong>LTV</span>
            </div>
        </div>

        <section class="crm-summary" aria-label="Resumo 360 graus">
            <article><span>Oportunidades abertas</span><strong>R$ {{ number_format((float) $openOpportunities, 2, ',', '.') }}</strong></article>
            <article><span>Carteira do cliente</span><strong>R$ {{ number_format((float) $totalOpportunities, 2, ',', '.') }}</strong></article>
            <article><span>Interações</span><strong>{{ $customer->interactions->count() }}</strong></article>
            <article><span>Perfis sociais</span><strong>{{ $customer->socialProfiles->count() }}</strong></article>
        </section>

        <div class="crm-grid">
            <section class="module-panel crm-section">
                <div class="panel-heading module-panel-heading"><div><h2>Contatos</h2><p>{{ $customer->contacts->count() }} pessoas vinculadas</p></div></div>
                @foreach ($customer->contacts as $contact)
                    <article class="crm-record">
                        <strong>{{ $contact->name }}{{ $contact->is_primary ? ' · Principal' : '' }}</strong>
                        <span>{{ $contact->role_position ?: 'Contato' }}</span>
                        <span>{{ $contact->email }}</span>
                        @if ($contact->whatsapp)<span>{{ $contact->whatsapp }}</span>@endif
                    </article>
                @endforeach
                <details class="crm-form-details">
                    <summary>Adicionar contato</summary>
                    <form method="post" action="{{ route('crm.contacts.store', $customer) }}" class="crm-inline-form">
                        @csrf
                        <div class="form-field"><label for="contact-name">Nome</label><input id="contact-name" name="name" required></div>
                        <div class="form-field"><label for="contact-email">E-mail</label><input id="contact-email" name="email" type="email" required></div>
                        <div class="form-field"><label for="contact-phone">Telefone</label><input id="contact-phone" name="phone"></div>
                        <div class="form-field"><label for="contact-position">Cargo</label><input id="contact-position" name="role_position"></div>
                        <label class="checkbox-field"><input name="is_primary" type="checkbox" value="1"> Contato principal</label>
                        <button class="button button--primary" type="submit">Salvar contato</button>
                    </form>
                </details>
            </section>

            <section class="module-panel crm-section">
                <div class="panel-heading module-panel-heading"><div><h2>Pipeline</h2><p>Oportunidades comerciais</p></div></div>
                @foreach ($customer->opportunities as $opportunity)
                    <article class="crm-record crm-record--opportunity">
                        <strong>{{ $opportunity->title }}</strong>
                        <span class="ticket-badge ticket-badge--status">{{ $opportunityStages[$opportunity->pipeline_stage] }}</span>
                        <span>R$ {{ number_format((float) $opportunity->estimated_value, 2, ',', '.') }} · {{ $opportunity->probability_percentage }}%</span>
                    </article>
                @endforeach
                <details class="crm-form-details">
                    <summary>Nova oportunidade</summary>
                    <form method="post" action="{{ route('crm.opportunities.store', $customer) }}" class="crm-inline-form">
                        @csrf
                        <div class="form-field"><label for="opp-title">Título</label><input id="opp-title" name="title" required></div>
                        <div class="form-field"><label for="opp-stage">Etapa</label><select id="opp-stage" name="pipeline_stage">@foreach ($opportunityStages as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></div>
                        <div class="form-field"><label for="opp-value">Valor estimado</label><input id="opp-value" name="estimated_value" type="number" min="0" step="0.01" value="0" required></div>
                        <div class="form-field"><label for="opp-probability">Probabilidade</label><input id="opp-probability" name="probability_percentage" type="number" min="0" max="100" value="20" required></div>
                        <div class="form-field"><label for="opp-close">Previsão de fechamento</label><input id="opp-close" name="expected_close_date" type="date"></div>
                        <div class="form-field"><label for="opp-assignee">Responsável</label><select id="opp-assignee" name="assigned_user_id"><option value="">Não atribuído</option>@foreach ($assignees as $assignee)<option value="{{ $assignee->id }}">{{ $assignee->name }}</option>@endforeach</select></div>
                        <div class="form-field"><label for="opp-loss-reason">Motivo da perda (obrigatório se perdida)</label><input id="opp-loss-reason" name="loss_reason" maxlength="255"></div>
                        <button class="button button--primary" type="submit">Criar oportunidade</button>
                    </form>
                </details>
            </section>

            <section class="module-panel crm-section crm-section--wide">
                <div class="panel-heading module-panel-heading"><div><h2>Interações</h2><p>Histórico unificado de front-office</p></div></div>
                @forelse ($customer->interactions->sortByDesc('created_at') as $interaction)
                    <article class="crm-record crm-record--interaction">
                        <strong>{{ $interaction->summary }}</strong>
                        <span>{{ $channels[$interaction->channel] }} · {{ $interaction->direction === 'inbound' ? 'Recebida' : 'Enviada' }}</span>
                        <span>{{ $interaction->logger->name }} · {{ $interaction->created_at->format('d/m/Y H:i') }}</span>
                        @if ($interaction->details)<p>{{ $interaction->details }}</p>@endif
                    </article>
                @empty
                    <p class="muted-copy">Nenhuma interação registrada.</p>
                @endforelse
                <details class="crm-form-details">
                    <summary>Registrar interação</summary>
                    <form method="post" action="{{ route('crm.interactions.store', $customer) }}" class="crm-inline-form">
                        @csrf
                        <div class="form-field"><label for="interaction-channel">Canal</label><select id="interaction-channel" name="channel">@foreach ($channels as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></div>
                        <div class="form-field"><label for="interaction-direction">Direção</label><select id="interaction-direction" name="direction"><option value="inbound">Recebida</option><option value="outbound">Enviada</option></select></div>
                        <div class="form-field"><label for="interaction-contact">Contato</label><select id="interaction-contact" name="contact_id"><option value="">Não vinculado</option>@foreach ($customer->contacts as $contact)<option value="{{ $contact->id }}">{{ $contact->name }}</option>@endforeach</select></div>
                        <div class="form-field"><label for="interaction-summary">Resumo</label><input id="interaction-summary" name="summary" maxlength="255" required></div>
                        <div class="form-field crm-field--wide"><label for="interaction-details">Detalhes</label><textarea id="interaction-details" name="details" rows="4" maxlength="5000"></textarea></div>
                        <div class="form-field"><label for="interaction-sentiment">Sentimento (-1 a 1)</label><input id="interaction-sentiment" name="sentiment_score" type="number" min="-1" max="1" step="0.01"></div>
                        <button class="button button--primary" type="submit">Registrar</button>
                    </form>
                </details>
            </section>

            <section class="module-panel crm-section crm-section--wide">
                <div class="panel-heading module-panel-heading"><div><h2>Perfis sociais</h2><p>Mapa social e engajamento</p></div></div>
                @foreach ($customer->socialProfiles as $profile)
                    <article class="crm-record">
                        <strong>{{ ucfirst($profile->network_name) }} · {{ $profile->handle ?: $profile->social_user_id }}</strong>
                        <span>Influência {{ $profile->influence_score }}/100 · {{ $profile->sentiment_index }}</span>
                        @if ($profile->profile_url)<a class="back-link" href="{{ $profile->profile_url }}" target="_blank" rel="noopener">Abrir perfil</a>@endif
                    </article>
                @endforeach
                <details class="crm-form-details">
                    <summary>Vincular perfil social</summary>
                    <form method="post" action="{{ route('crm.social-profiles.store', $customer) }}" class="crm-inline-form">
                        @csrf
                        <div class="form-field"><label for="social-network">Rede</label><select id="social-network" name="network_name"><option value="whatsapp">WhatsApp</option><option value="linkedin">LinkedIn</option><option value="twitter">X/Twitter</option><option value="instagram">Instagram</option><option value="reclameaqui">Reclame Aqui</option></select></div>
                        <div class="form-field"><label for="social-id">Identificador</label><input id="social-id" name="social_user_id" required></div>
                        <div class="form-field"><label for="social-handle">@nome ou telefone</label><input id="social-handle" name="handle"></div>
                        <div class="form-field"><label for="social-url">URL</label><input id="social-url" name="profile_url" type="url"></div>
                        <div class="form-field"><label for="social-influence">Influência</label><input id="social-influence" name="influence_score" type="number" min="0" max="100" value="0"></div>
                        <button class="button button--primary" type="submit">Vincular perfil</button>
                    </form>
                </details>
            </section>
        </div>
    </main>
</div>
@endsection
