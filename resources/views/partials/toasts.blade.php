@php
    $failed = session('error');
    if (! $failed && $errors->any()) {
        $failed = $errors->count() === 1 ? $errors->first() : 'Periksa lagi isian yang ditandai merah.';
    }
@endphp

<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    @if (session('status'))
        <div class="toast fade show toast--success" role="status" data-bs-delay="3000">
            <span class="toast-icon"><x-icon name="check" /></span>
            <p><strong>Berhasil</strong>{{ session('status') }}</p>
            <button class="btn-close" type="button" aria-label="Tutup notifikasi" data-bs-dismiss="toast"></button>
        </div>
    @endif
    @if ($failed)
        <div class="toast fade show toast--error" role="alert" data-bs-delay="5000">
            <span class="toast-icon"><x-icon name="alert" /></span>
            <p><strong>Gagal</strong>{{ $failed }}</p>
            <button class="btn-close" type="button" aria-label="Tutup notifikasi" data-bs-dismiss="toast"></button>
        </div>
    @endif
</div>
