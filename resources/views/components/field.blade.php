@props(['label','name','type'=>'text','value'=>''])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}" {{ $attributes }}>
    @error($name) <p class="error" role="alert">{{ $message }}</p> @enderror
</div>
