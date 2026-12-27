@props(['legend', 'selected'])

<fieldset>
    <legend class="form-label">{{ $legend }}</legend>
    <div>
        @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $value => $label)
            <div class="form-check form-check-inline">
                <input class="form-check-input" id="type-{{ $value }}" type="radio" name="type" value="{{ $value }}" @checked($selected === $value) required>
                <label class="form-check-label" for="type-{{ $value }}">{{ $label }}</label>
            </div>
        @endforeach
    </div>
    @error('type') <p class="invalid-feedback d-block">{{ $message }}</p> @enderror
</fieldset>
