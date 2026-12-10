@extends('components.layouts.app')

@section('title', 'Novo cliente')

@section('body')
<div class="module-shell">
    @include('components.crm.navigation')

    <main class="module-content module-content--narrow">
        <a class="back-link" href="{{ route('crm.customers.index') }}">← Voltar aos clientes</a>
        <div class="module-heading">
            <div>
                <p class="eyebrow">CRM · {{ auth()->user()->tenant->name }}</p>
                <h1>Novo cliente</h1>
                <p class="muted-copy">Cadastre uma organização ou pessoa física na carteira.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <p>Revise os campos indicados:</p>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form class="module-panel ticket-form" method="post" action="{{ route('crm.customers.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-field">
                    <label for="name">Nome ou razão social</label>
                    <input id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
                </div>
                <div class="form-field">
                    <label for="trade_name">Nome fantasia <span class="optional-label">(opcional)</span></label>
                    <input id="trade_name" name="trade_name" value="{{ old('trade_name') }}" maxlength="255">
                </div>
                <div class="form-field">
                    <label for="document_number">CNPJ ou CPF</label>
                    <input id="document_number" name="document_number" value="{{ old('document_number') }}" maxlength="32" required>
                </div>
                <div class="form-field">
                    <label for="type">Tipo</label>
                    <select id="type" name="type" required>
                        @foreach ($types as $value => $label)<option value="{{ $value }}" @selected(old('type', 'B2B') === $value)>{{ $label }}</option>@endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="segment">Segmento <span class="optional-label">(opcional)</span></label>
                    <input id="segment" name="segment" value="{{ old('segment') }}" maxlength="50">
                </div>
                <div class="form-field">
                    <label for="lifecycle_stage">Estágio</label>
                    <select id="lifecycle_stage" name="lifecycle_stage" required>
                        @foreach ($stages as $value => $label)<option value="{{ $value }}" @selected(old('lifecycle_stage', 'lead') === $value)>{{ $label }}</option>@endforeach
                    </select>
                </div>
                <div class="form-field">
                    <label for="relationship_score">Score de relacionamento</label>
                    <input id="relationship_score" name="relationship_score" type="number" min="0" max="100" value="{{ old('relationship_score', 50) }}" required>
                </div>
            </div>
            <div class="form-actions">
                <a class="button button--secondary" href="{{ route('crm.customers.index') }}">Cancelar</a>
                <button class="button button--primary" type="submit">Salvar cliente</button>
            </div>
        </form>
    </main>
</div>
@endsection
