@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Dashboard admin</h1>
            <p>Kelola SpendWise dari sini. Data keuangan user tidak ditampilkan.</p>
        </div>
    </header>
    <div class="row row-cols-1 row-cols-lg-3 g-4">
        <x-stat-card label="User terdaftar" icon="user"><p class="big-number">{{ number_format($userCount, 0, ',', '.') }}</p></x-stat-card>
        <x-stat-card label="Kategori bawaan" icon="tag"><p class="big-number">{{ number_format($categoryCount, 0, ',', '.') }}</p></x-stat-card>
        <x-stat-card label="Transaksi tercatat" icon="transactions"><p class="big-number">{{ number_format($transactionCount, 0, ',', '.') }}</p></x-stat-card>
    </div>
    <section class="card card-body">
        <h2>Yang bisa kamu lakukan</h2>
        <ul class="item-list">
            <li><x-icon-tile name="tag" /><span>Kelola kategori bawaan<small>Kategori yang langsung tersedia untuk semua user.</small></span><a class="btn btn-outline-secondary" href="{{ route('admin.categories.index') }}">Buka<span class="visually-hidden"> Kategori</span></a></li>
            <li><x-icon-tile name="user" /><span>Lihat daftar user<small>Cari akun menurut nama atau email.</small></span><a class="btn btn-outline-secondary" href="{{ route('admin.users') }}">Buka<span class="visually-hidden"> User</span></a></li>
            <li><x-icon-tile name="chart" /><span>Lihat statistik<small>Seberapa ramai SpendWise dipakai.</small></span><a class="btn btn-outline-secondary" href="{{ route('admin.analytics') }}">Buka<span class="visually-hidden"> Statistik</span></a></li>
        </ul>
    </section>
@endsection
