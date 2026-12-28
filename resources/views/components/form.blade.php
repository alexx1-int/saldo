@props(['resource', 'item', 'title'])
<div class="edit-wrap">
    <a class="link mb-5" href="{{ route($resource.'.index') }}"><i data-lucide="arrow-left"></i> Назад</a>
    <section class="panel">
        <h1 class="mb-6">{{ $title }}</h1>
        <form class="stack" action="{{ $item->exists ? route($resource.'.update', $item) : route($resource.'.store') }}" method="post">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            {{ $slot }}
            <div class="flex flex-wrap gap-3 pt-2">
                <button class="btn">Сохранить</button>
                <a class="btn secondary" href="{{ route($resource.'.index') }}">Отмена</a>
            </div>
        </form>
        @if ($item->exists)
            <form action="{{ route($resource.'.destroy', $item) }}" method="post" class="mt-6 border-t pt-4" data-confirm="Удалить запись?">
                @csrf
                @method('DELETE')
                <button class="link danger"><i data-lucide="trash-2"></i>Удалить</button>
            </form>
        @endif
    </section>
</div>
