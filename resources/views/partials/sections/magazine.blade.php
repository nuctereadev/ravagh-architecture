<!-- MAGAZINE -->
<section id="magazine">
 <div class="wrap">
  <h2 class="sec" style="margin-top:0">{!! hl_em(setting('magazine_title')) !!}</h2>
  <div class="mag-grid">
   @if ($featuredArticle)
   <article class="mag-big">
    <img src="{{ image_url($featuredArticle->image, 'mag-microcement.jpg') }}" alt="{{ $featuredArticle->alt }}">
    <div class="shade"></div>
    <div class="meta">
     <span class="cat">{{ $featuredArticle->category }}</span>
     <h3><a href="{{ route('magazine.show', $featuredArticle) }}">{{ $featuredArticle->title }}</a></h3>
     <p>{{ $featuredArticle->excerpt }}</p>
    </div>
    <a class="mag-hit" href="{{ route('magazine.show', $featuredArticle) }}" aria-label="{{ $featuredArticle->title }}"></a>
   </article>
   @endif
   <div class="slider-wrap"><div class="slider mag-list" data-slider>
    @foreach ($articles as $article)
     <article class="mag"><img src="{{ image_url($article->image, 'mag-light.jpg') }}" alt="{{ $article->alt }}"><div><span class="cat">{{ $article->category }}</span><h3><a href="{{ route('magazine.show', $article) }}">{{ $article->title }}</a></h3><small>{{ $article->read_time }}</small><br><a class="more" href="{{ route('magazine.show', $article) }}">{{ setting('magazine_read_more', 'ادامه مطلب ←') }}</a></div></article>
    @endforeach
   </div><div class="snav"></div></div>
  </div>
  <div class="all-link"><a class="btn btn-w" href="{{ route('magazine.index') }}">{{ setting('magazine_more_btn', 'مشاهده بیشتر') }} <span>←</span></a></div>
 </div>
</section>
