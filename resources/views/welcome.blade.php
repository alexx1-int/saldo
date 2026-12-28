<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite('resources/css/app.css')
</head>
<body class="grid min-h-screen place-items-center">
    <h1 class="text-3xl font-semibold">{{ config('app.name') }}</h1>
</body>
</html>
