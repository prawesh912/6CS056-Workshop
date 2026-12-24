@props(['label', 'name', 'type' => 'text', 'value' => '', 'placeholder' => ''])
<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" {{ $attributes }}>
    @error($name)
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>
