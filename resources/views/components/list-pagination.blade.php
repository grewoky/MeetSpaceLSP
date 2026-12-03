@props(['items', 'label' => 'data'])

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mt-3">
    <p class="small text-secondary mb-0">
        Menampilkan
        <strong>{{ $items->firstItem() ?? 0 }}-{{ $items->lastItem() ?? 0 }}</strong>
        dari <strong>{{ $items->total() }}</strong> {{ $label }}.
    </p>

    @if ($items->hasPages())
        {{ $items->links('pagination::bootstrap-5') }}
    @endif
</div>
