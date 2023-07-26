
@if ($paginator->hasPages())
    <nav class="custom_pagination">

        <ul class="pagination_links">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="disabled"><span>«</span></li>
            @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"><li>«</li></a>
            @endif

            @if($paginator->currentPage() > 3)
            <a href="{{ $paginator->url(1) }}"><li class="hidden-xs">1</li></a>
            @endif
            @if($paginator->currentPage() > 4)
                <li><span>...</span></li>
            @endif
            @foreach(range(1, $paginator->lastPage()) as $i)
                @if($i >= $paginator->currentPage() - 2 && $i <= $paginator->currentPage() + 2)
                    @if ($i == $paginator->currentPage())
                        <li class="active"><span>{{ $i }}</span></li>
                    @else
                    <a href="{{ $paginator->url($i) }}"><li>{{ $i }}</li></a>
                    @endif
                @endif
            @endforeach
            @if($paginator->currentPage() < $paginator->lastPage() - 3)
                <li><span>...</span></li>
            @endif
            @if($paginator->currentPage() < $paginator->lastPage() - 2)
            <a href="{{ $paginator->url($paginator->lastPage()) }}"><li class="hidden-xs">{{ $paginator->lastPage() }}</li></a>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"><li>»</li></a>
            @else
                <li class="disabled"><span>»</span></li>
            @endif
        </ul>
    
    </nav>
    
@endif
