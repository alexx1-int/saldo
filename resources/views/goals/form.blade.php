@extends('layouts.app', ['title'=>'Цель'])
@section('content')
<x-form resource="goals" :item="$goal" :title="$goal->exists ? 'Изменить цель' : 'Новая цель'">
    <x-field name="name" label="На что копите?" :value="$goal->name" maxlength="60" required />
    <x-field name="target" label="Целевая сумма, BYN" inputmode="decimal" :value="$goal->exists ? \App\Support\Money::format($goal->target_minor,false) : ''" required />
    <x-field name="current" label="Уже накоплено, BYN" inputmode="decimal" :value="\App\Support\Money::format($goal->current_minor ?? 0,false)" required />
    <p class="muted">Укажите всю накопленную сумму. Баланс месяца рассчитывается только по операциям.</p>
</x-form>
@endsection
