@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>Ini kondisi keuanganmu di {{ now()->translatedFormat('F Y') }}.</p>
        </div>
        <a class="btn btn-primary desktop-action" href="{{ route('transactions.create') }}"><x-icon name="plus" /> Catat transaksi</a>
    </header>

    @if (! $summary || $transactions->isEmpty())
        @include('partials.getting-started', ['hasBudget' => (bool) $summary, 'hasTransactions' => $transactions->isNotEmpty()])
    @endif

    @if ($summary)
        @include('partials.daily-limit')
        @include('partials.warnings')

        <div class="row row-cols-1 row-cols-lg-3 g-4">
            <x-stat-card label="Sisa budget bulan ini" icon="wallet">
                <p class="big-number"><x-rupiah :amount="$summary->remaining()" /></p>
                <x-budget-status :used="$summary->spent()" :limit="$summary->budget" bar />
                <p class="figure-note">Bulan sudah berjalan {{ $summary->monthProgress() }}%. Budgetmu <x-rupiah :amount="$summary->budget" />.</p>
            </x-stat-card>
            @include('partials.prediction')
            @include('partials.balance')
        </div>
    @else
        <div class="row">@include('partials.balance')</div>
    @endif

    @if ($summary)
        <section class="card card-body">
            <header class="card-heading">
                <div><h2>Budget per kategori</h2><p>Yang paling perlu diperhatikan ada di atas.</p></div>
                <a href="{{ route('budgets.index') }}">Atur budget</a>
            </header>
            @if ($summary->budgetedCategories()->isEmpty())
                <p class="empty-note">Belum ada budget kategori. Tambahkan kalau kamu ingin membatasi kategori tertentu, misalnya Makanan.</p>
            @else
                <ul class="category-list">
                    @foreach ($summary->budgetedCategories() as $category)
                        <li class="category-item">
                            <x-category-icon :name="$category->name" />
                            <div>
                                <div class="category-line">
                                    <h3>{{ $category->name }}</h3>
                                    <span><x-rupiah :amount="$category->spent" /> dari <x-rupiah :amount="$category->limit" /></span>
                                </div>
                                <x-budget-status :used="$category->spent" :limit="$category->limit" :fixed="$category->is_fixed" bar />
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    <div class="row row-cols-1 row-cols-md-2 g-4">
        <div class="col"><section class="card card-body h-100">
            <header class="card-heading"><h2>Pengeluaran 6 bulan terakhir</h2><a href="{{ route('analytics') }}">Lihat analisis</a></header>
            @if ($months->sum('expense') === 0)
                <p class="empty-note">Belum ada pengeluaran.</p>
            @else
                <x-bar-chart :points="$months" :series="['expense' => 'Pengeluaran']" heading="Bulan" />
            @endif
        </section></div>
        <div class="col"><section class="card card-body h-100">
            <header class="card-heading"><h2>Transaksi terbaru</h2><a href="{{ route('transactions.index') }}">Lihat semua</a></header>
            @if ($transactions->isEmpty())
                <p class="empty-note">Belum ada transaksi.</p>
            @else
                <ul class="item-list">
                    @foreach ($transactions as $transaction)
                        <li>
                            <x-category-icon :name="$transaction->category_name" :type="$transaction->type" />
                            <span>{{ $transaction->description ?? $transaction->category_name }}<small>{{ $transaction->category_name }} · {{ $transaction->transaction_date->translatedFormat('j M Y') }}</small></span>
                            <strong @class(['income-text' => $transaction->type === 'income'])><x-rupiah :amount="$transaction->signedAmount()" signed /></strong>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section></div>
    </div>
@endsection
