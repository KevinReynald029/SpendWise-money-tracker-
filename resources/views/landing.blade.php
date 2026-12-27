@extends('layouts.guest')

@section('title', 'Tahu berapa yang aman dibelanjakan')

@section('header-actions')
    <nav aria-label="Akun">
        @auth
            <a class="btn btn-primary" href="{{ route(auth()->user()->homeRoute()) }}">Dashboard</a>
        @else
            <a class="btn btn-outline-secondary" href="{{ route('login') }}">Masuk</a>
        @endauth
    </nav>
@endsection

@section('content')
    <main class="container landing" id="main-content" tabindex="-1">
        <section class="landing-hero">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h1>Berapa uang yang masih aman kamu belanjakan hari ini?</h1>
                    <p>SpendWise menghitungnya dari budget dan pengeluaranmu, jadi kamu bisa memutuskan sebelum membeli.</p>
                    @guest
                        <div class="landing-actions">
                            <a class="btn btn-primary" href="{{ route('register') }}">Buat akun gratis</a>
                            <a class="btn btn-outline-secondary" href="{{ route('login') }}">Sudah punya akun</a>
                        </div>
                    @endguest
                </div>
                <figure class="col-lg-6 preview">
                    <div class="card card-body focus-card">
                        <div>
                            <p class="figure-label">Masih aman dibelanjakan hari ini</p>
                            <p class="big-number">Rp40.000</p>
                            <progress value="20000" max="60000" aria-label="Contoh batas harian terpakai"></progress>
                            <p class="figure-note">Terpakai Rp20.000 dari batas Rp60.000</p>
                        </div>
                    </div>
                    <div class="card card-body category-item">
                        <x-category-icon name="Makanan" />
                        <div>
                            <div class="category-line"><strong>Makanan</strong><span>Rp390.000 dari Rp600.000</span></div>
                            <x-budget-status :used="390000" :limit="600000" bar />
                        </div>
                    </div>
                    <figcaption>Contoh tampilan di dashboard</figcaption>
                </figure>
            </div>
        </section>

        <section>
            <h2>Cara kerjanya</h2>
            <ol class="row row-cols-1 row-cols-lg-3 g-4 how-list">
                <li class="col"><span class="step-number">1</span><h3>Atur budget</h3><p>Tentukan batas pengeluaranmu untuk sebulan.</p></li>
                <li class="col"><span class="step-number">2</span><h3>Catat transaksi</h3><p>Masukkan setiap uang yang masuk dan keluar.</p></li>
                <li class="col"><span class="step-number">3</span><h3>Lihat batas hari ini</h3><p>SpendWise memberi tahu berapa yang masih aman dibelanjakan.</p></li>
            </ol>
        </section>

        <section>
            <h2>Yang kamu dapatkan</h2>
            <ul class="row row-cols-1 row-cols-lg-3 g-4 feature-list">
                <li class="col"><div class="card card-body h-100"><x-icon-tile name="calendar" /><h3>Batas harian</h3><p>Sisa budget dibagi ke hari yang tersisa, dan menyesuaikan setiap hari.</p></div></li>
                <li class="col"><div class="card card-body h-100"><x-icon-tile name="chart" /><h3>Prediksi total pengeluaran bulan ini</h3><p>Lihat lebih awal apakah pengeluaranmu akan melewati budget.</p></div></li>
                <li class="col"><div class="card card-body h-100"><x-icon-tile name="cart" /><h3>Cek belanja</h3><p>Masukkan harga barang dan lihat dampaknya sebelum membeli.</p></div></li>
            </ul>
        </section>
    </main>
@endsection
