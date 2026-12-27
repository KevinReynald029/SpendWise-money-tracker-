@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <main class="container auth-main" id="main-content" tabindex="-1">
        <div class="card overflow-hidden">
            <div class="row g-0">
                @include('partials.auth-aside')
                <section class="col-md-7 auth-card">
                    <header>
                        <h1>Masuk ke akunmu</h1>
                        <p>Lihat berapa yang masih aman dibelanjakan hari ini.</p>
                    </header>
                    <form class="auth-form" action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        <x-text-input name="email" label="Email" type="email" autocomplete="email" maxlength="255" placeholder="nama@kampus.ac.id" />
                        <x-password-input name="password" label="Kata sandi" autocomplete="current-password" />
                        <div class="form-check">
                            <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1" @checked(old('remember'))>
                            <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                        </div>
                        <button class="btn btn-primary" type="submit">Masuk</button>
                    </form>
                    <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                </section>
            </div>
        </div>
    </main>
@endsection
