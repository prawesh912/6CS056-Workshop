@props(['label', 'name', 'options' => [], 'selected' => ''])
<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>
        @foreach($options as $option)
            <option value="{{ $option }}" {{ old($name, $selected) === $option ? 'selected' : '' }}>{{ $option }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>
