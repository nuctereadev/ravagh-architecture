@if ($paginator->hasPages())
 <div class="pager">
  @if ($paginator->onFirstPage())
   <span class="pg dis">→ قبلی</span>
  @else
   <a href="{{ $paginator->previousPageUrl() }}" rel="prev">→ قبلی</a>
  @endif

  @foreach ($elements as $element)
   @if (is_string($element))
    <span class="pg dis">{{ $element }}</span>
   @endif
   @if (is_array($element))
    @foreach ($element as $page => $url)
     @if ($page == $paginator->currentPage())
      <span class="pg cur">{{ fa_number($page) }}</span>
     @else
      <a href="{{ $url }}">{{ fa_number($page) }}</a>
     @endif
    @endforeach
   @endif
  @endforeach

  @if ($paginator->hasMorePages())
   <a href="{{ $paginator->nextPageUrl() }}" rel="next">بعدی ←</a>
  @else
   <span class="pg dis">بعدی ←</span>
  @endif
 </div>
@endif
