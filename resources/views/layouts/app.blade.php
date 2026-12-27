@php
    $user = auth()->user();
    $isTransactionForm = request()->routeIs('transactions.create', 'transactions.edit');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body @class(['has-mobile-action' => ! $user->isAdmin() && ! $isTransactionForm])>
    <a class="skip-link" href="#main-content">Langsung ke isi</a>
    @include('partials.toasts')
    @include('partials.sidebar')

    <div class="workspace">
        <header class="topbar">
            <div class="topbar-left">
                <button class="btn icon-button d-md-none" type="button" aria-label="Buka menu" aria-controls="sidebar" data-bs-toggle="offcanvas" data-bs-target="#sidebar"><x-icon name="menu" /></button>
                <time datetime="{{ now()->toDateString() }}">{{ now()->translatedFormat('l, j F Y') }}</time>
            </div>
            <div class="topbar-right">
                <x-theme-toggle />
                <a class="account-link" href="{{ route('profile.edit') }}" aria-label="Profil {{ $user->name }}">
                    <span class="avatar" aria-hidden="true">{{ $user->initials() }}</span>
                    <span>{{ $user->name }}</span>
                </a>
            </div>
        </header>
        <main class="container-xl content" id="main-content" tabindex="-1">
            @yield('content')
        </main>
    </div>

    @unless ($user->isAdmin() || $isTransactionForm)
        <div class="mobile-action">
            <a class="btn btn-primary" href="@yield('create-url', route('transactions.create'))"><x-icon name="plus" /> Catat transaksi</a>
        </div>
    @endunless
    @stack('modals')
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
