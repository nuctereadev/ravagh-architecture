<!-- ABOUT -->
<section id="about">
 <div class="wrap about-grid">
  <div>
   <span class="tag"><i></i>{{ setting('about_tag') }}</span>
   <h2 class="sec">{!! hl_em(setting('about_title')) !!}</h2>
   <p class="lead">{{ setting('about_text') }}</p>
   <div class="feats">
    @foreach ($features as $feature)
     <div class="feat"><span class="ic">{{ $feature->icon }}</span><div><b>{{ $feature->title }}</b><small>{{ $feature->subtitle }}</small></div></div>
    @endforeach
   </div>
   <div class="stats">
    @foreach ($stats as $stat)
     <div><b>{{ $stat->value }}</b><small>{{ $stat->label }}</small></div>
    @endforeach
   </div>
   <div class="hero-cta">
    <a class="btn btn-o" href="#voices">{{ setting('about_more_btn', 'بیشتر درباره ما') }} <span>←</span></a>
    <button class="btn btn-w" id="catalogBtn" type="button">{{ setting('catalog_btn', 'دانلود کاتالوگ ⭳') }}</button>
   </div>
  </div>
  <div class="about-img">
   <img src="{{ image_url(setting('about_image'), 'about.jpg') }}" alt="{{ setting('about_image_alt') }}">
   <span class="chip">{{ setting('about_chip') }}</span>
   <div class="exp"><span class="ic">✦</span><div><b>{{ setting('about_exp_value', '۱۴+') }}</b><small>{{ setting('about_exp_label') }}</small></div></div>
   <button class="video" id="videoBtn" type="button">
    <span class="play">▶</span>
    <span>{{ setting('video_title', 'ویدیو معرفی استودیو') }}<small id="videoHint">{{ setting('video_hint', '۲ دقیقه، آشنایی با تیم رواق') }}</small></span>
   </button>
  </div>
 </div>
</section>
