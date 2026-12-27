@props(['label', 'icon', 'tone' => 'blue'])

<div class="col">
    <section class="card card-body h-100 stat-card">
        <header class="d-flex align-items-center gap-3"><x-icon-tile :name="$icon" :tone="$tone" /><h2 class="figure-label">{{ $label }}</h2></header>
        {{ $slot }}
    </section>
</div>
