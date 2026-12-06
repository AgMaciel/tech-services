@extends('components.layouts.app')

@section('title', 'Abrir chamado')

@section('body')
<div class="module-shell">
    @include('components.helpdesk.navigation')

    <main class="module-content module-content--narrow">
        <a class="back-link" href="{{ route('helpdesk.index') }}">← Voltar aos chamados</a>
        <div class="module-heading">
            <div>
                <p class="eyebrow">HelpDesk · {{ auth()->user()->tenant->name }}</p>
                <h1>Abrir chamado</h1>
                <p class="muted-copy">Descreva o problema para ajudar a equipe a fazer a triagem.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <p>Revise os campos indicados:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="module-panel ticket-form" method="post" action="{{ route('helpdesk.store') }}">
            @csrf
            <div class="form-field">
                <label for="subject">Título do chamado</label>
                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="160" required>
                @error('subject') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-grid">
                <div class="form-field">
                    <label for="type">Tipo de solicitação</label>
                    <select id="type" name="type" required>
                        <option value="">Selecione</option>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type') <small class="field-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-field">
                    <label for="severity">Severidade</label>
                    <select id="severity" name="severity" required>
                        <option value="">Selecione</option>
                        @foreach ($severities as $value => $label)
                            <option value="{{ $value }}" @selected(old('severity') === $value)>{{ $value }} · {{ $label }}</option>
                        @endforeach
                    </select>
                    <small>Use a criticidade acordada com sua equipe de atendimento.</small>
                    @error('severity') <small class="field-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-field">
                    <label for="module">Módulo afetado</label>
                    <select id="module" name="module" required>
                        <option value="">Selecione</option>
                        @foreach ($modules as $value => $label)
                            <option value="{{ $value }}" @selected(old('module') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('module') <small class="field-error">{{ $message }}</small> @enderror
                </div>
                <div class="form-field">
                    <label for="environment">Ambiente</label>
                    <select id="environment" name="environment" required>
                        <option value="">Selecione</option>
                        @foreach ($environments as $value => $label)
                            <option value="{{ $value }}" @selected(old('environment') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('environment') <small class="field-error">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="form-field">
                <label for="endpoint">Endpoint ou área afetada <span class="optional-label">(opcional)</span></label>
                <input id="endpoint" name="endpoint" type="text" value="{{ old('endpoint') }}" maxlength="255" placeholder="Ex.: /api/v1/tickets">
                @error('endpoint') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-field">
                <label for="description">Descrição e passos para reproduzir</label>
                <textarea id="description" name="description" rows="7" maxlength="5000" required>{{ old('description') }}</textarea>
                <small>Não inclua senhas, tokens ou outros dados secretos.</small>
                @error('description') <small class="field-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-actions">
                <a class="button button--secondary" href="{{ route('helpdesk.index') }}">Cancelar</a>
                <button class="button button--primary" type="submit">Enviar chamado</button>
            </div>
        </form>
    </main>
</div>
@endsection
