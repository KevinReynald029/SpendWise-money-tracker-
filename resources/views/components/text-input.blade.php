@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => true])

<div>
    <label class="form-label" for="{{ $name }}">{{ $label }}</label>
    <input @class(['form-control', 'is-invalid' => $errors->has($name)]) id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required) @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror {{ $attributes }}>
    @error($name) <p class="invalid-feedback" id="{{ $name }}-error">{{ $message }}</p> @enderror
</div>
