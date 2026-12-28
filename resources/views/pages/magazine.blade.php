@extends('layouts.app')

@section('title', 'مجله دیزاین | '.setting('site_name', 'استودیو رواق'))
@section('description', 'مقالات و تحلیل‌های استودیو رواق درباره معماری، طراحی داخلی، بازسازی و چیدمان فضا.')

@section('content')
<main>
 <section class="page-hero">
  <div class="wrap">
   <div class="crumbs">
    <a href="{{ route('home') }}">خانه</a><span class="sep">/</span><span>مجله دیزاین</span>
   </div>
   <span class="tag"><i></i>تحلیل و آموزش</span>
   <h1>مجله‌ی دیزاین <em>استودیو رواق</em></h1>
   <p class="lead">تجربه‌ها، استانداردها و ایده‌های طراحی داخلی و معماری را در این بخش بخوانید.</p>

   <div class="mag-page-grid">
    @forelse ($articles as $article)
     <article class="acard">
      <a class="thumb" href="{{ route('magazine.show', $article) }}"><img src="{{ image_url($article->image, 'mag-light.jpg') }}" alt="{{ $article->alt }}"></a>
      <div class="body">
       <span class="cat">{{ $article->category }}</span>
       <h3><a href="{{ route('magazine.show', $article) }}">{{ $article->title }}</a></h3>
       <p>{{ $article->excerpt }}</p>
       <div class="foot">
        <small>{{ $article->read_time }}</small>
        <a class="more" href="{{ route('magazine.show', $article) }}">{{ setting('magazine_read_more', 'ادامه مطلب ←') }}</a>
       </div>
      </div>
     </article>
    @empty
     <div class="empty-box">هنوز مطلبی منتشر نشده است.</div>
    @endforelse
   </div>
  </div>
 </section>
</main>
@endsection
