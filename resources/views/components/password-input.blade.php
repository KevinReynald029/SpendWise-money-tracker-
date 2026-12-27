@props(['name', 'label', 'autocomplete', 'help' => null])

@php($id = str_replace('_', '-', $name))
<div>
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <div class="input-group password-field">
        <input @class(['form-control', 'is-invalid' => $errors->has($name)]) id="{{ $id }}" name="{{ $name }}" type="password" autocomplete="{{ $autocomplete }}" required @error($name) aria-invalid="true" @enderror aria-describedby="{{ $id }}-note">
        <button class="btn btn-outline-secondary" type="button" aria-label="Tampilkan {{ mb_strtolower($label) }}" aria-controls="{{ $id }}" aria-pressed="false" data-password-toggle><x-icon name="eye" /><x-icon name="eye-off" /></button>
    </div>
    <div id="{{ $id }}-note">
        @if ($errors->has($name))
            <p class="invalid-feedback d-block">{{ $errors->first($name) }}</p>
        @elseif ($help)
            <p class="form-text">{{ $help }}</p>
        @endif
    </div>
</div>
