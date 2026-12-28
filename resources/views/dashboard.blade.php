@extends('layouts.app', ['title'=>'Обзор'])

@section('content')
@php($period = ['month'=>$month->format('Y-m')])
<div class="toolbar">
    <h1>Обзор бюджета</h1>
    <x-month :month="$month" />
    <a class="btn" href="{{ route('transactions.create', $period) }}"><i data-lucide="plus"></i>Добавить операцию</a>
</div>
<div class="metrics">
    <section class="panel balance">
        <p><i data-lucide="wallet"></i> Баланс за месяц</p>
        <strong>@money($income - $spent) <small>BYN</small></strong>
    </section>
    <section class="panel">
        <p><i class="income" data-lucide="arrow-down-left"></i> Доходы</p>
        <strong>@money($income) <small>BYN</small></strong>
    </section>
    <section class="panel">
        <p><i class="expense" data-lucide="arrow-up-right"></i> Расходы</p>
        <strong>@money($spent) <small>BYN</small></strong>
    </section>
</div>
@foreach($alerts as $alert)
    <p class="notice"><i data-lucide="bell"></i>{{ $alert }}</p>
@endforeach
<div class="dashboard">
    <section class="panel">
        <div class="between">
            <h2>Расходы по категориям</h2>
            <a class="link" href="{{ route('categories.index',$period) }}">Лимиты <i data-lucide="arrow-right"></i></a>
        </div>
        @if($spent)
            <div class="analysis">
                <div class="donut">
                    <canvas width="500" height="500" data-parts="{{ $expenses->pluck('total')->toJson() }}" aria-label="Доли расходов"></canvas>
                    <div><strong>@money($spent)</strong><p class="muted">BYN</p></div>
                </div>
                <div class="legend">
                    @foreach ($expenses as $item)
                        <a href="{{ route('transactions.index',$period + ['category'=>$item->id]) }}">
                            <span class="dot"></span>
                            <span class="truncate">{{ $item->name }}</span>
                            <span class="muted">{{ round($item->total * 100 / $spent) }}%</span>
                            <strong>@money($item->total)</strong>
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <div class="empty">Добавьте расход, чтобы увидеть распределение по категориям.
                <a class="link mt-4" href="{{ route('categories.create') }}">Создать категорию</a>
            </div>
        @endif
    </section>
    <section class="panel">
        <div class="between mb-5">
            <h2>Мои цели</h2>
            <a class="link" href="{{ route('goals.index') }}">Все цели <i data-lucide="arrow-right"></i></a>
        </div>
        @forelse($goals->take(3) as $goal)
            <x-progress :goal="$goal" />
        @empty
            <a class="link" href="{{ route('goals.create') }}">Добавить цель</a>
        @endforelse
    </section>
</div>
<section class="panel mt-5">
    <div class="between mb-2"><h2>Последние операции</h2><a class="link" href="{{ route('transactions.index',$period) }}">Все операции <i data-lucide="arrow-right"></i></a></div>
    <x-operations :items="$recent" />
</section>
@endsection
