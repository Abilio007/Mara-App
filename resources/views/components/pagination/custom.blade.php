@if ($paginator->hasPages())

<div>
     <link rel="stylesheet" href="{{ asset('css/finalizar.css') }}">
    <div class="custom-pagination-wrapper">
    <nav class="custom-pagination">

        {{-- Botão Anterior --}}
        @if ($paginator->onFirstPage())
            <span class="cp-btn disabled">‹</span>
        @else
            <button wire:click="previousPage" class="cp-btn">‹</button>
        @endif

        {{-- Páginas --}}
        @foreach ($elements as $element)
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="cp-btn active">{{ $page }}</span>
                    @else
                        <button wire:click="gotoPage({{ $page }})" class="cp-btn">
                            {{ $page }}
                        </button>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Botão Próximo --}}
        @if ($paginator->hasMorePages())
            <button wire:click="nextPage" class="cp-btn">›</button>
        @else
            <span class="cp-btn disabled">›</span>
        @endif

    </nav>
</div>
</div>
@endif