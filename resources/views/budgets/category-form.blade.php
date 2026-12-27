@extends('layouts.app')

@section('title', $categoryBudget->exists ? 'Ubah budget '.$categoryBudget->category->name : 'Tambah budget kategori')

@section('content')
    <header class="page-heading">
        <div>
            <h1>@yield('title')</h1>
            <p>Bagian dari budget {{ now()->translatedFormat('F Y') }} sebesar <x-rupiah :amount="$budget->amount" />.</p>
        </div>
    </header>

    <section class="card card-body form-card">
        <form class="form-stack" action="{{ $categoryBudget->exists ? route('budgets.categories.update', $categoryBudget) : route('budgets.categories.store', $budget) }}" method="POST">
            @csrf
            @if ($categoryBudget->exists) @method('PUT') @endif

            @unless ($categoryBudget->exists)
                <div>
                    <label class="form-label" for="category_id">Kategori</label>
                    <select @class(['form-select', 'is-invalid' => $errors->has('category_id')]) id="category_id" name="category_id" required @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $selected) == $category->id)>{{ $category->optionLabel() }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="invalid-feedback" id="category_id-error">{{ $message }}</p> @enderror
                    <x-new-category-link from="budget" />
                </div>
            @endunless

            <x-amount-input name="amount" label="Budget kategori (Rp)" :value="$categoryBudget->amount" />
            <x-scope-choice :selected="old('scope', $scope)" />

            <div class="form-actions">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-outline-secondary" href="{{ route('budgets.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
