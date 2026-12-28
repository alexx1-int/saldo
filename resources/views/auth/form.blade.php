@extends('layouts.app', ['title' => $register ? 'Регистрация' : 'Вход'])

@section('content')
<div class="auth">
    <section class="welcome">
        <div class="brand"><x-logo /></div>
        <h1>Личный бюджет на одном экране</h1>
        <p>Следите за расходами, задавайте лимиты и откладывайте на важные цели.</p>
    </section>
    <section class="login">
        <h1>{{ $register ? 'Создать аккаунт' : 'Вход в Сальдо' }}</h1>
        <form method="post" class="stack mt-6">
            @csrf
            @if($register)
                <x-field name="name" label="Имя" maxlength="60" autocomplete="name" required />
            @endif
            <x-field name="email" label="Электронная почта" type="email" autocomplete="email" placeholder="name@example.com" required />
            <x-field name="password" label="Пароль" type="password" :autocomplete="$register ? 'new-password' : 'current-password'" :placeholder="$register ? 'От 8 символов' : ''" required />
            @if($register)
                <x-field name="password_confirmation" label="Повторите пароль" type="password" autocomplete="new-password" required />
            @endif
            <button class="btn">{{ $register ? 'Зарегистрироваться' : 'Войти' }}<i data-lucide="arrow-right"></i></button>
        </form>
        <a class="link mt-5" href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'Уже есть аккаунт? Войти' : 'Создать аккаунт' }}</a>
        @if (!$register && app()->environment('local'))
            <div class="demo">
                <p>Демо с примерами операций</p>
                <button type="button" class="link" data-demo>Заполнить данные для входа</button>
            </div>
        @endif
    </section>
</div>
@endsection
