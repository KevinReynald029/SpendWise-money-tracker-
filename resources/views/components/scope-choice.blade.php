@props(['selected', 'legend' => 'Berlaku untuk', 'id' => 'scope'])

<fieldset>
    <legend class="form-label">{{ $legend }}</legend>
    <div>
        @foreach (['month' => 'Bulan ini saja', 'onward' => 'Bulan ini dan seterusnya'] as $value => $label)
            <div class="form-check form-check-inline">
                <input class="form-check-input" id="{{ $id }}-{{ $value }}" type="radio" name="scope" value="{{ $value }}" @checked($selected === $value) required>
                <label class="form-check-label" for="{{ $id }}-{{ $value }}">{{ $label }}</label>
            </div>
        @endforeach
    </div>
    @error('scope') <p class="invalid-feedback d-block">{{ $message }}</p> @enderror
</fieldset>
