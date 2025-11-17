@if ($paginator->hasPages())

<ul class="styled-pagination text-center theme-btn ">
    {{-- Previous Page Link --}}
    @if ($paginator->onFirstPage())
    <li class="prev disabled " aria-disabled="true" aria-label="@lang('pagination.previous')">
        <i class="fa-solid fa-angle-right fa-fw"></i>
    </li>
    @else
    <li class="prev ">
        <a class="theme-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')"><i class="fa-solid fa-angle-right fa-fw"></i></a>
    </li>
    @endif

    {{-- Pagination Elements --}}
    @foreach ($elements as $element)
    {{-- "Three Dots" Separator --}}
    @if (is_string($element))
    <li class="theme-btn disabled" aria-disabled="true"><span class="btn">{{ $element }}</span></li>
    @endif

    {{-- Array Of Links --}}
    @if (is_array($element))
    @foreach ($element as $page => $url)
    @if ($page == $paginator->currentPage())
    <li class="theme-btn" aria-current="page"><a class="active btn">{{ $page }}</a></li>
    @else
    <li class="theme-btn"><a href="{{ $url }}" class="btn">{{ $page }}</a></li>
    @endif
    @endforeach
    @endif
    @endforeach

    {{-- Next Page Link --}}
    @if ($paginator->hasMorePages())
    <li class="next btn">
        <a class="theme-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')"><i class="fa-solid fa-angle-left fa-fw"></i></a>
    </li>
    @else
    <li class="next  disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
        <span class="" aria-hidden="true"><i class="fa-solid fa-angle-left fa-fw"></i></span>
    </li>
    @endif
</ul>
@endif