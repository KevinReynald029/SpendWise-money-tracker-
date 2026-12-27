@props(['id', 'action', 'title', 'blocked' => null])

<button class="btn btn-outline-danger" type="button" aria-label="{{ $title }}" data-bs-toggle="modal" data-bs-target="#{{ $id }}"><x-icon name="trash" /> Hapus</button>

@push('modals')
    <div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title" id="{{ $id }}-title">{{ $blocked ? 'Belum bisa dihapus' : $title.'?' }}</h2>
                    <button class="btn-close" type="button" aria-label="Tutup" data-bs-dismiss="modal"></button>
                </div>
                @if ($blocked)
                    <p class="modal-body">{{ $blocked }}</p>
                    <div class="modal-footer"><button class="btn btn-primary" type="button" data-bs-dismiss="modal">Mengerti</button></div>
                @else
                    <form action="{{ $action }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <p>{{ $slot }}</p>
                            {{ $fields ?? '' }}
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                            <button class="btn btn-danger" type="submit">Ya, hapus</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endpush
