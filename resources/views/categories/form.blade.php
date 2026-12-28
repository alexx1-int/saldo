@extends('layouts.app', ['title'=>'Категория'])
@section('content')
<x-form resource="categories" :item="$category" :title="$category->exists ? 'Изменить категорию' : 'Новая категория'">
    <x-field name="name" label="Название" :value="$category->name" maxlength="50" placeholder="Например, Продукты" required />
    <div class="field">
        <label for="type">Тип операции</label>
        <select id="type" name="type" required>
            <option value="expense">Расход</option>
            <option value="income" @selected(old('type',$category->type) === 'income')>Доход</option>
        </select>
        @error('type') <p class="error">{{ $message }}</p> @enderror
    </div>
    <div id="limit-box">
        <x-field name="limit" label="Лимит на месяц, BYN" :value="$category->limit_minor ? \App\Support\Money::format($category->limit_minor,false) : ''" inputmode="decimal" placeholder="Без лимита" />
    </div>
</x-form>
@endsection
