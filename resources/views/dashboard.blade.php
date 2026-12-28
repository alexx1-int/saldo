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
<div>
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
