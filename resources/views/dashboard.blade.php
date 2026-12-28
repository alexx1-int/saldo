<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Сальдо</title></head>
<body>
    <h1>{{ auth()->user()->name }}</h1>
    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button>Выйти</button>
    </form>
</body>
</html>
