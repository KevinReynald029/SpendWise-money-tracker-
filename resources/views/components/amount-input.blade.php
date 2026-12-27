@props(['name', 'label', 'value' => null])

@php
    $value = old($name, $value);
    $value = is_numeric($value) && (int) $value == $value ? number_format((int) $value, 0, ',', '.') : $value;
@endphp
<div>
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <input @class(['form-control', 'is-invalid' => $errors->has($name)]) id="{{ $name }}" name="{{ $name }}" type="text" inputmode="numeric" autocomplete="off" maxlength="15" placeholder="0" value="{{ $value }}" required data-amount-input @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
    @error($name) <p class="invalid-feedback" id="{{ $name }}-error">{{ $message }}</p> @enderror
</div>
