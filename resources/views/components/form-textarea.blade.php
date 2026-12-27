@props(['name', 'label', 'value' => null])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' => $errors->has($name) ? 'input-error' : '']) }}
    >{{ old($name, $value) }}</textarea>
    @error($name)
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>
