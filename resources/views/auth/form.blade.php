<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>{{ $register ? 'Регистрация' : 'Вход' }}</title>
    @vite('resources/css/app.css')
</head>
<body>
    <main class="mx-auto max-w-md p-6">
        <h1>{{ $register ? 'Создать аккаунт' : 'Вход в Сальдо' }}</h1>
        <form method="post" class="grid gap-4 my-6">
            @csrf
            @if($register)
                <x-field name="name" label="Имя" maxlength="60" autocomplete="name" required />
            @endif
            <x-field name="email" label="Электронная почта" type="email" autocomplete="email" placeholder="name@example.com" required />
            <x-field name="password" label="Пароль" type="password" :autocomplete="$register ? 'new-password' : 'current-password'" :placeholder="$register ? 'От 8 символов' : ''" required />
            @if($register)
                <x-field name="password_confirmation" label="Повторите пароль" type="password" autocomplete="new-password" required />
            @endif
            <button class="bg-green-800 text-white p-2">{{ $register ? 'Зарегистрироваться' : 'Войти' }}</button>
        </form>
        <a class="link mt-5" href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'Уже есть аккаунт? Войти' : 'Создать аккаунт' }}</a>
    </main>
</body>
</html>
