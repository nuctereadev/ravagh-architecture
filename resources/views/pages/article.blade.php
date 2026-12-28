@extends('layouts.app')

@section('title', $article->title.' | مجله '.setting('site_name', 'استودیو رواق'))
@section('description', \Illuminate\Support\Str::limit(strip_tags($article->excerpt ?: $article->body), 155))

@section('content')
<main>
 <article>
  <div class="wrap">
   <div class="article-head">
    <div class="wrap" style="width:auto;margin:0;padding:0;max-width:none">
     <div class="crumbs">
      <a href="{{ route('home') }}">خانه</a><span class="sep">/</span>
      <a href="{{ route('magazine.index') }}">مجله دیزاین</a><span class="sep">/</span>
      <span>{{ $article->category ?: 'مطلب' }}</span>
     </div>
     <span class="cat">{{ $article->category }}</span>
     <h1>{{ $article->title }}</h1>
     <div class="meta">
      <span>◷ {{ $article->read_time ?: '۵ دقیقه مطالعه' }}</span>
      <span>✎ استودیو رواق</span>
      <span>◈ {{ $article->created_at?->format('Y-m-d') }}</span>
     </div>
    </div>
    <div class="article-cover">
     <img src="{{ image_url($article->image, 'mag-light.jpg') }}" alt="{{ $article->alt }}">
    </div>
   </div>

   <div class="article-body">
    @if ($article->excerpt)
     <p class="lead-line">{{ $article->excerpt }}</p>
    @endif
    @foreach (preg_split('/\r\n|\r|\n/', (string) $article->body) as $paragraph)
     @if (trim($paragraph) !== '')
      <p>{{ trim($paragraph) }}</p>
     @endif
    @endforeach
   </div>

   <div class="article-actions">
    <div class="tags">
     @if ($article->category)<span>{{ $article->category }}</span>@endif
     <span>معماری داخلی</span>
     <span>استودیو رواق</span>
    </div>
    <a class="btn btn-w" href="{{ route('home') }}#contact">مشاوره با معماران رواق <span>←</span></a>
   </div>
  </div>

  @if ($more->isNotEmpty())
  <section class="related">
   <div class="wrap">
    <h2 class="sec">مطالب <em>بیشتر</em></h2>
    <div class="mag-page-grid">
     @foreach ($more as $item)
      <article class="acard">
       <a class="thumb" href="{{ route('magazine.show', $item) }}"><img src="{{ image_url($item->image, 'mag-light.jpg') }}" alt="{{ $item->alt }}"></a>
       <div class="body">
        <span class="cat">{{ $item->category }}</span>
        <h3><a href="{{ route('magazine.show', $item) }}">{{ $item->title }}</a></h3>
        <div class="foot">
         <small>{{ $item->read_time }}</small>
         <a class="more" href="{{ route('magazine.show', $item) }}">{{ setting('magazine_read_more', 'ادامه مطلب ←') }}</a>
        </div>
       </div>
      </article>
     @endforeach
    </div>
   </div>
  </section>
  @endif
 </article>
</main>
@endsection
