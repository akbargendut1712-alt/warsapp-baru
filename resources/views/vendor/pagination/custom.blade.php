@if ($paginator->hasPages()) 
<div class="pagination-arrows-wrapper"> 
    <div class="pagination-arrows"> 
        @if ($paginator->onFirstPage()) 
            <button class="arrow-btn arrow-left" disabled aria-label="Halaman Sebelumnya">
                <i class="fa fa-chevron-left"></i>
            </button> 
        @else 
            <a href="{{ $paginator->previousPageUrl() }}" class="arrow-btn arrow-left" aria-label="Halaman Sebelumnya">
                <i class="fa fa-chevron-left"></i>
            </a> 
        @endif 

        <span class="page-info">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages()) 
            <a href="{{ $paginator->nextPageUrl() }}" class="arrow-btn arrow-right" aria-label="Halaman Berikutnya">
                <i class="fa fa-chevron-right"></i>
            </a> 
        @else 
            <button class="arrow-btn arrow-right" disabled aria-label="Halaman Berikutnya">
                <i class="fa fa-chevron-right"></i>
            </button> 
        @endif 
    </div> 
</div> 
@endif 