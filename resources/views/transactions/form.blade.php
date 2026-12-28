@extends('layouts.app', ['title'=>'Операция'])
@section('content')
@if ($categories->isEmpty())
    <div class="panel edit-wrap">
        <h1>Создайте категорию</h1>
        <p class="my-4">Для первой операции понадобится категория дохода или расхода.</p>
        <a class="btn" href="{{ route('categories.create') }}">Добавить категорию</a>
    </div>
@else
    <x-form resource="transactions" :item="$transaction" :title="$transaction->exists ? 'Редактировать операцию' : 'Новая операция'">
        <div class="field">
            <label for="category_id">Категория</label>
            <select id="category_id" name="category_id" required>
                <option value="">Выберите категорию</option>
                @foreach(['expense'=>'Расход', 'income'=>'Доход'] as $type=>$label)
                    @if(isset($categories[$type]))
                        <optgroup label="{{ $label }}">
                            @foreach ($categories[$type] as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id',$transaction->category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                @endforeach
            </select>
            @error('category_id') <p class="error">{{ $message }}</p> @enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="amount" label="Сумма, BYN" inputmode="decimal" placeholder="0,00" :value="$transaction->exists ? \App\Support\Money::format($transaction->amount_minor,false) : ''" required />
            <x-field name="date" label="Дата" type="date" :value="$date->toDateString()" min="1900-01-01" :max="today()->toDateString()" required />
        </div>
        <x-field name="description" label="Описание" :value="$transaction->description" maxlength="255" />
        <x-field name="tags" label="Теги через запятую" :value="$transaction->tags->pluck('name')->implode(', ')" maxlength="200" placeholder="Дом, семья" />
    </x-form>
@endif
@endsection
