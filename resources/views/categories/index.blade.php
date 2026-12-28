@extends('layouts.app', ['title'=>'Категории'])
@section('content')
<div class="toolbar">
    <h1>Категории</h1>
    <x-month :month="$month" />
    <a class="btn" href="{{ route('categories.create') }}"><i data-lucide="plus"></i>Добавить категорию</a>
</div>
<div class="dashboard">
    @foreach(['expense'=>'Расходы и лимиты','income'=>'Доходы'] as $type=>$title)
        <section class="panel">
            <h2 class="mb-3">{{ $title }}</h2>
            @forelse($categories->get($type,[]) as $item)
                <a class="row" href="{{ route('categories.edit',$item) }}">
                    <span class="badge {{ $type }}"><i data-lucide="{{ $item->icon() }}"></i></span>
                    <div class="grow min-w-0">
                        <div class="between flex-wrap">
                            <strong>{{ $item->name }}</strong>
                            <span>@money($item->total ?? 0) @if($item->limit_minor) из @money($item->limit_minor) @endif BYN</span>
                        </div>
                        @if ($item->limit_minor)
                            <div class="track"><div class="{{ $item->total >= $item->limit_minor ? 'over' : '' }}" style="width:{{ min(100, 100*$item->total/$item->limit_minor) }}%"></div></div>
                            @if ($item->total > $item->limit_minor)
                                <span class="error">Превышение на @money($item->total - $item->limit_minor) BYN</span>
                            @else
                                <span class="muted">Осталось @money($item->limit_minor - $item->total) BYN</span>
                            @endif
                        @endif
                    </div>
                    <i data-lucide="chevron-right"></i>
                </a>
            @empty
                <p class="empty">Категорий пока нет.</p>
            @endforelse
        </section>
    @endforeach
</div>
@endsection
