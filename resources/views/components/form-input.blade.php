@props(['name', 'label', 'type' => 'text', 'value' => null])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge(['class' => $errors->has($name) ? 'input-error' : '']) }}
    >
    @error($name)
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>
