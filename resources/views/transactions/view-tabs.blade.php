<nav class="nav nav-pills view-tabs" aria-label="Pilih tampilan transaksi">
    @foreach (['transactions.calendar' => 'Kalender', 'transactions.index' => 'Daftar'] as $route => $label)
        <a @class(['nav-link', 'active' => request()->routeIs($route)]) href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
