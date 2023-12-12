<style>
    .go-to-page-btn {
        display: inline-block;
        margin-left: 5px;
        font-size: 14px;
        font-weight: bold;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid black;
        color: black;
        background-color: white;
        border-radius: 4px;
        transition: background-color 0.3s ease;
    }

    .go-to-page-btn:hover {
        background-color: white;
    }
</style>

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

            {{-- Page Number Input --}}
            <li>
                <form method="get" action="{{ $paginator->url($paginator->currentPage()) }}">
                    <input type="number" name="page" class="page-input" min="1" max="{{ $paginator->lastPage() }}" value="{{ $paginator->currentPage() }}">
                    <button type="submit" class="go-to-page-btn">Go</button>
                </form>
            </li>
        </ul>
    </nav>
@endif

