@extends('components.layouts.app')

@section('title', 'Criar conta')

@section('body')
<main class="auth-shell">
    <section class="auth-card" aria-labelledby="auth-title">
        <a class="module-brand auth-brand" href="{{ route('dashboard') }}">
            <span class="brand__mark" aria-hidden="true">TS</span>
            <span>Tech Services</span>
        </a>
        <h1 id="auth-title">Cadastre sua empresa</h1>
        <p class="auth-intro">Crie o espaço da sua empresa para começar a acompanhar chamados.</p>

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

        <form class="stacked-form" method="post" action="{{ route('register.store') }}">
            @csrf
            <div class="form-field">
                <label for="tenant_name">Nome da empresa</label>
                <input id="tenant_name" name="tenant_name" type="text" value="{{ old('tenant_name') }}" maxlength="120" autocomplete="organization" required autofocus>
            </div>
            <div class="form-field">
                <label for="name">Seu nome</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" maxlength="120" autocomplete="name" required>
            </div>
            <div class="form-field">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required>
            </div>
            <div class="form-field">
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required aria-describedby="password-help">
                <small id="password-help">Use pelo menos 12 caracteres.</small>
            </div>
            <div class="form-field">
                <label for="password_confirmation">Confirme a senha</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required>
            </div>
            <button class="button button--primary form-submit" type="submit">Criar conta e empresa</button>
        </form>

        <p class="auth-switch">Já tem uma conta? <a href="{{ route('login') }}">Entrar</a></p>
    </section>
</main>
@endsection
