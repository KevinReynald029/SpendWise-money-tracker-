@extends('layouts.app')

@section('title', 'User')

@section('content')
    <header class="page-heading">
        <div>
            <h1>User</h1>
            <p>Akun yang terdaftar di SpendWise. Data keuangannya tidak ditampilkan.</p>
        </div>
    </header>

    <form class="card card-body" action="{{ route('admin.users') }}" method="GET" role="search">
        <div class="row g-2 align-items-end">
            <div class="col"><label class="form-label" for="q">Cari user</label><input class="form-control" id="q" name="q" type="search" value="{{ $search }}" maxlength="255" placeholder="Nama atau email"></div>
            <div class="col-auto"><button class="btn btn-primary" type="submit">Cari</button></div>
        </div>
    </form>

    @if ($users->isEmpty())
        <section class="card card-body empty-state">
            <h2>{{ $search === '' ? 'Belum ada user' : 'User tidak ditemukan' }}</h2>
            <p>{{ $search === '' ? 'User akan muncul di sini setelah mendaftar.' : 'Coba kata pencarian lain.' }}</p>
            @if ($search !== '') <a class="btn btn-outline-secondary" href="{{ route('admin.users') }}">Tampilkan semua</a> @endif
        </section>
    @else
        <section class="card card-body" aria-labelledby="users-title">
            <header class="card-heading">
                <div><h2 id="users-title">Daftar user</h2><p>{{ number_format($users->total(), 0, ',', '.') }} user</p></div>
                @if ($search !== '') <a href="{{ route('admin.users') }}">Tampilkan semua</a> @endif
            </header>
            <div class="table-responsive">
                <table class="table align-middle mb-0 data-table user-table stack-table">
                    <thead><tr><th scope="col">Nama</th><th scope="col">Email</th><th scope="col">Terdaftar</th></tr></thead>
                    <tbody>
                        @foreach ($users as $listedUser)
                            <tr>
                                <th scope="row" class="wide">{{ $listedUser->name }}</th>
                                <td class="wide">{{ $listedUser->email }}</td>
                                <td class="wide">{{ $listedUser->created_at?->translatedFormat('j M Y') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $users->links('partials.pagination') }}
        </section>
    @endif
@endsection
