@extends('layouts.app', ['title'=>'Операции'])
@section('content')
<div class="toolbar">
    <h1>Операции</h1>
    <x-month :month="$month" />
    <a class="btn" href="{{ route('transactions.create',['month'=>$month->format('Y-m')]) }}"><i data-lucide="plus"></i>Добавить операцию</a>
</div>
<section class="panel">
    <x-operations :items="$transactions" :tags="true" />
</section>
@endsection
