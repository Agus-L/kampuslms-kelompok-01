{{-- Custom Livewire Pagination View — selaras dengan resources/views/vendor/pagination/default.blade.php --}}
<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination" class="pagination">
            {{-- Info Text --}}
            <p class="pagination-info">
                Menampilkan
                <span class="pagination-info-bold">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
                dari
                <span class="pagination-info-bold">{{ $paginator->total() }}</span>
                data
            </p>

            {{-- Page Links --}}
            <div class="pagination-links">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span class="pagination-btn pagination-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </span>
                @else
                    <button
                        type="button"
                        wire:click="previousPage('{{ $paginator->getPageName() }}')"
                        wire:loading.attr="disabled"
                        class="pagination-btn pagination-prev"
                        rel="prev"
                        aria-label="Halaman sebelumnya"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                @endif

                {{-- Page Numbers --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="pagination-btn pagination-dots" aria-disabled="true">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <span wire:key="paginator-{{ $paginator->getPageName() }}-page{{ $page }}">
                                @if ($page == $paginator->currentPage())
                                    <span class="pagination-btn pagination-active" aria-current="page">{{ $page }}</span>
                                @else
                                    <button
                                        type="button"
                                        wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                                        wire:loading.attr="disabled"
                                        class="pagination-btn"
                                    >{{ $page }}</button>
                                @endif
                            </span>
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <button
                        type="button"
                        wire:click="nextPage('{{ $paginator->getPageName() }}')"
                        wire:loading.attr="disabled"
                        class="pagination-btn pagination-next"
                        rel="next"
                        aria-label="Halaman berikutnya"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                @else
                    <span class="pagination-btn pagination-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </span>
                @endif
            </div>
        </nav>
    @endif
</div>
