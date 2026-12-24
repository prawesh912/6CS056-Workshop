@props(['label', 'name', 'value' => ''])
<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="3" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>
