@extends('layouts.app', ['title'=>'Цели'])
@section('content')
<div class="toolbar">
    <h1>Мои цели</h1>
    <a class="btn" href="{{ route('goals.create') }}"><i data-lucide="plus"></i>Добавить цель</a>
</div>
<div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
    @forelse($goals as $goal)
        <section class="panel">
            <div class="between mb-5">
                <span class="badge income"><i data-lucide="{{ $goal->progress() === 100 ? 'check' : 'target' }}"></i></span>
                <a class="link" href="{{ route('goals.edit',$goal) }}">Изменить <i data-lucide="pencil"></i></a>
            </div>
            <x-progress :goal="$goal" />
            <p class="mt-4 font-semibold">
                @if($goal->progress() === 100) Цель достигнута
                @else Осталось @money($goal->target_minor - $goal->current_minor) BYN @endif
            </p>
        </section>
    @empty
        <p class="panel">Добавьте первую цель, чтобы отслеживать накопления.</p>
    @endforelse
</div>
@endsection
