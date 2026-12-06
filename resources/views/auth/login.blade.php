@extends('components.layouts.app')

@section('title', 'Entrar')

@section('body')
<main class="auth-shell">
    <section class="auth-card" aria-labelledby="auth-title">
        <a class="module-brand auth-brand" href="{{ route('dashboard') }}">
            <span class="brand__mark" aria-hidden="true">TS</span>
            <span>Tech Services</span>
        </a>
        <h1 id="auth-title">Acesse sua conta</h1>
        <p class="auth-intro">Entre para acompanhar e abrir chamados da sua empresa.</p>

        @if ($errors->any())
            <div class="form-errors" role="alert">
                <p>Não foi possível entrar:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="stacked-form" method="post" action="{{ route('login.store') }}">
            @csrf
            <div class="form-field">
                <label for="email">E-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>
            <div class="form-field">
                <label for="password">Senha</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <label class="checkbox-field">
                <input name="remember" type="checkbox" value="1">
                <span>Manter conectado</span>
            </label>
            <button class="button button--primary form-submit" type="submit">Entrar</button>
        </form>

        <p class="auth-switch">Ainda não tem uma empresa cadastrada? <a href="{{ route('register') }}">Criar conta</a></p>
    </section>
</main>
@endsection
