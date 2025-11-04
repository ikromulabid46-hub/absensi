@if($presensi->hasPages())
<div class="pagination">
    <div class="pagination-info">
        Menampilkan {{ $presensi->firstItem() ?? 0 }} sampai {{ $presensi->lastItem() ?? 0 }} dari {{ $presensi->total() }} data
    </div>
    <div class="pagination-links">
        <!-- Previous Page Link -->
        @if ($presensi->onFirstPage())
            <span class="page-link disabled">&laquo; Sebelumnya</span>
        @else
            <a href="#" class="page-link" data-page="{{ $presensi->currentPage() - 1 }}">&laquo; Sebelumnya</a>
        @endif

        <!-- Pagination Elements -->
        @foreach ($presensi->getUrlRange(1, $presensi->lastPage()) as $page => $url)
            @if ($page == $presensi->currentPage())
                <span class="page-link active">{{ $page }}</span>
            @else
                <a href="#" class="page-link" data-page="{{ $page }}">{{ $page }}</a>
            @endif
        @endforeach

        <!-- Next Page Link -->
        @if ($presensi->hasMorePages())
            <a href="#" class="page-link" data-page="{{ $presensi->currentPage() + 1 }}">Selanjutnya &raquo;</a>
        @else
            <span class="page-link disabled">Selanjutnya &raquo;</span>
        @endif
    </div>
</div>
@else
<div class="pagination">
    <div class="pagination-info">
        Menampilkan semua {{ $presensi->count() }} data
    </div>
</div>
@endif