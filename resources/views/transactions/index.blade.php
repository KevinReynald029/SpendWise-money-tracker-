@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Transaksi</h1>
            <p>Semua uang yang masuk dan keluar. Klik nama transaksi untuk melihat detailnya.</p>
        </div>
        <a class="btn btn-primary desktop-action" href="{{ route('transactions.create') }}"><x-icon name="plus" /> Catat transaksi</a>
    </header>

    @include('transactions.view-tabs')

    <form class="card card-body filter-form" action="{{ route('transactions.index') }}" method="GET" role="search">
        @php($activeCount = count(array_filter(Arr::except($filters, 'sort'))))
        <details open data-filter>
            <summary>Filter transaksi{{ $activeCount ? " ({$activeCount} aktif)" : '' }}</summary>
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 g-3 mt-1">
                <div class="col">
                    <label class="form-label" for="type">Jenis</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">Semua jenis</option>
                        <option value="expense" @selected(($filters['type'] ?? '') === 'expense')>Pengeluaran</option>
                        <option value="income" @selected(($filters['type'] ?? '') === 'income')>Pemasukan</option>
                    </select>
                </div>
                <div class="col">
                    <label class="form-label" for="category_id">Kategori</label>
                    <select class="form-select" id="category_id" name="category_id">
                        <option value="">Semua kategori</option>
                        <x-category-options :categories="$categories" :selected="$filters['category_id'] ?? null" />
                    </select>
                </div>
                <div class="col"><label class="form-label" for="from">Dari tanggal</label><input class="form-control" id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}"></div>
                <div class="col"><label class="form-label" for="to">Sampai tanggal</label><input class="form-control" id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}"></div>
                <div class="col">
                    <label class="form-label" for="sort">Urutkan</label>
                    <select class="form-select" id="sort" name="sort">
                        @foreach (['newest' => 'Tanggal terbaru', 'oldest' => 'Tanggal terlama', 'highest' => 'Jumlah terbesar', 'lowest' => 'Jumlah terkecil'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['sort'] ?? 'newest') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col col-xl-6"><label class="form-label" for="q">Cari transaksi</label><input class="form-control" id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" maxlength="255" placeholder="Contoh: makan siang atau Transportasi"></div>
                <div class="col align-self-end"><button class="btn btn-primary w-100" type="submit">Terapkan</button></div>
            </div>
        </details>
    </form>

    @if ($transactions->isEmpty() && $isFiltered)
        <section class="card card-body empty-state">
            <h2>Tidak ada transaksi yang cocok</h2>
            <p>Coba ganti kata pencarian atau filternya.</p>
            <a class="btn btn-outline-secondary" href="{{ route('transactions.index') }}">Hapus filter</a>
        </section>
    @elseif ($transactions->isEmpty())
        <section class="card card-body empty-state">
            <x-icon-tile name="transactions" />
            <h2>Belum ada transaksi</h2>
            <p>Catat pemasukan atau pengeluaran pertamamu.</p>
            <a class="btn btn-primary" href="{{ route('transactions.create') }}">Catat transaksi</a>
        </section>
    @else
        <section class="card card-body" aria-labelledby="transactions-title">
            <header class="card-heading">
                <div>
                    <h2 id="transactions-title">Daftar transaksi</h2>
                    <p>{{ number_format($transactions->total(), 0, ',', '.') }} transaksi</p>
                </div>
                @if ($isFiltered) <a href="{{ route('transactions.index') }}">Hapus filter</a> @endif
            </header>
            <div class="table-responsive">
                <table class="table align-middle mb-0 data-table transaction-table stack-table">
                    <thead><tr><th scope="col">Transaksi</th><th scope="col">Kategori</th><th scope="col">Tanggal</th><th scope="col" class="amount">Jumlah</th><th scope="col" class="actions">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <th scope="row"><span class="cell-title"><x-category-icon :name="$transaction->category_name" :type="$transaction->type" /><a href="{{ route('transactions.show', $transaction) }}">{{ $transaction->description ?? $transaction->category_name }}</a></span></th>
                                <td class="category"><span class="chip">{{ $transaction->category_name }}</span></td>
                                <td class="date">{{ $transaction->transaction_date->translatedFormat('j M Y') }}</td>
                                <td @class(['amount', 'income-text' => $transaction->type === 'income'])><x-rupiah :amount="$transaction->signedAmount()" signed /></td>
                                <td class="actions">
                                    @php($name = $transaction->description ?? $transaction->category_name)
                                    <div class="row-actions">
                                        <x-edit-link :href="route('transactions.edit', $transaction)" :title="'Ubah transaksi '.$name" />
                                        <x-delete-button :id="'delete-transaction-'.$transaction->id" :action="route('transactions.destroy', $transaction)" title="Hapus transaksi">
                                            {{ $name }} sebesar <x-rupiah :amount="$transaction->amount" /> akan dihapus dan tidak bisa dikembalikan.
                                        </x-delete-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $transactions->links('partials.pagination') }}
        </section>
    @endif
@endsection
