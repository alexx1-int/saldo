@extends('layouts.app', ['title'=>'Операции'])
@section('content')
<div class="toolbar">
    <h1>Операции</h1>
    <x-month :month="$month" />
    <a class="btn" href="{{ route('transactions.create',['month'=>$month->format('Y-m')]) }}"><i data-lucide="plus"></i>Добавить операцию</a>
</div>
<section class="panel">
    <form method="get" class="filters">
        <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
        <input type="search" aria-label="Поиск" name="search" value="{{ $search }}" maxlength="100" placeholder="Описание или тег">
        <select name="category" aria-label="Категория">
            <option value="">Все категории</option>
            @foreach($categories as $item)
                <option value="{{ $item->id }}" @selected($item->id === $category)>{{ $item->name }}</option>
            @endforeach
        </select>
        <select name="sort" aria-label="Сортировка">
            <option value="date">Сначала новые</option>
            <option value="amount" @selected($sort === 'amount')>По убыванию суммы</option>
        </select>
        <button class="btn secondary">Применить</button>
    </form>
    <x-operations :items="$transactions" :tags="true" />
    @if($transactions->hasPages())
        <div class="between mt-5">
            <a class="link" @if($transactions->previousPageUrl()) href="{{ $transactions->previousPageUrl() }}" @endif>← Назад</a>
            <span>{{ $transactions->currentPage() }} из {{ $transactions->lastPage() }}</span>
            <a class="link" @if($transactions->nextPageUrl()) href="{{ $transactions->nextPageUrl() }}" @endif>Далее →</a>
        </div>
    @endif
</section>
@endsection
