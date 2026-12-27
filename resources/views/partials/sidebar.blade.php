@php
    $menu = $user->isAdmin()
        ? [
            '' => [['admin.dashboard', 'overview', 'Dashboard']],
            'Kelola' => [['admin.users', 'user', 'User'], ['admin.categories.index', 'tag', 'Kategori']],
            'Pantau' => [['admin.analytics', 'chart', 'Statistik']],
        ]
        : [
            '' => [['dashboard', 'overview', 'Dashboard']],
            'Keuangan' => [['transactions.calendar', 'transactions', 'Transaksi'], ['budgets.index', 'wallet', 'Budget'], ['categories.index', 'tag', 'Kategori']],
            'Pantau' => [['analytics', 'chart', 'Analisis'], ['spending-control', 'cart', 'Cek belanja']],
            'Akun' => [['profile.edit', 'user', 'Profil']],
        ];
@endphp

<aside class="offcanvas-md offcanvas-start sidebar" id="sidebar" tabindex="-1" aria-label="Menu SpendWise">
    <header class="sidebar-header">
        <a class="brand" href="{{ route($user->homeRoute()) }}"><img class="brand-mark" src="{{ asset('images/logo.png') }}" alt="" width="40" height="40">SpendWise</a>
        <button class="btn-close d-md-none" type="button" aria-label="Tutup menu" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
    </header>
    <nav class="main-nav" aria-label="Navigasi utama">
        @foreach ($menu as $group => $links)
            @if ($group)
                <h2>{{ $group }}</h2>
            @endif
            <ul class="nav nav-pills flex-column gap-1">
                @foreach ($links as [$route, $icon, $label])
                    @php
                        $isActive = request()->routeIs(str_replace(['.index', '.calendar'], '.*', $route));
                    @endphp
                    <li class="nav-item"><a @class(['nav-link', 'active' => $isActive]) href="{{ route($route) }}" @if ($isActive) aria-current="page" @endif><span class="menu-icon"><x-icon :name="$icon" /></span> {{ $label }}</a></li>
                @endforeach
            </ul>
        @endforeach
    </nav>
    <form class="sidebar-footer" action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="nav-link" type="submit"><span class="menu-icon"><x-icon name="logout" /></span> Keluar</button>
    </form>
</aside>
