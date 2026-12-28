<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Сальдо</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
@auth
    <header>
        <div class="shell top">
            <a class="brand" href="{{ route('dashboard') }}"><x-logo /></a>
            <nav aria-label="Разделы">
                @foreach (['dashboard'=>'Обзор', 'transactions'=>'Операции', 'categories'=>'Категории', 'goals'=>'Цели'] as $name=>$label)
                    <a href="{{ route($name === 'dashboard' ? $name : $name.'.index') }}"
                       @if(request()->routeIs($name, $name.'.*')) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <details class="account">
                <summary><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span>
                    <span class="user">{{ auth()->user()->name }}</span><i data-lucide="chevron-down"></i>
                </summary>
                <div class="dropdown">
                    <strong>{{ auth()->user()->name }}</strong>
                    <p class="muted">{{ auth()->user()->email }}</p>
                    <form action="{{ route('logout') }}" method="post">@csrf
                        <button class="btn secondary mt-4 w-full"><i data-lucide="log-out"></i> Выйти</button>
                    </form>
                </div>
            </details>
        </div>
    </header>
@endauth
<main class="shell">
    @foreach (['success','error'] as $status)
        @if (session($status)) <p class="notice {{ $status }}" role="status">{{ session($status) }}</p> @endif
    @endforeach
    @yield('content')
</main>
</body>
</html>
