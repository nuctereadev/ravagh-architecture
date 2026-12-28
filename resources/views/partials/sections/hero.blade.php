<!-- HERO -->
<div class="hero">
 <div class="wrap hero-grid">
  <div>
   <span class="tag"><i></i>{{ setting('hero_tag') }}</span>
   <h1>{!! hero_title(setting('hero_title')) !!}</h1>
   <p>{{ setting('hero_text') }}</p>
   <div class="hero-cta">
    <a class="btn btn-o" href="#projects">{{ setting('hero_cta1', 'پروژه‌های ما') }} <span>←</span></a>
    <a class="btn btn-w" href="#contact">{{ setting('hero_cta2', 'مشاوره رایگان') }}</a>
   </div>
   <div class="trust">
    <div class="avatars" aria-hidden="true">
     <span style="background:#2c4a3c">آ</span><span style="background:#f27a12">س</span><span style="background:#8a6d4b">م</span><span style="background:#54655c">ر</span>
    </div>
    <div><b>{{ setting('trust_title', '۱۸۰+ کارفرمای راضی') }}</b><small>{{ setting('trust_sub') }}</small></div>
    <div><div class="stars">★★★★★ <b style="color:var(--ink)">{{ setting('trust_rating', '۴.۹') }}</b></div><small>{{ setting('trust_rating_label') }}</small></div>
   </div>
  </div>
  <div class="hero-img">
   <div class="frame"><img src="{{ image_url(setting('hero_image'), 'hero.jpg') }}" alt="{{ setting('hero_alt') }}"></div>
   <span class="spark" aria-hidden="true">✦</span>
  </div>
  <div class="steps" id="steps">
   <span class="tag"><i></i>{{ setting('steps_tag') }}</span>
   <h3>{{ setting('steps_title') }}</h3>
   <div class="slider steps-track" data-slider>
   @foreach ($steps as $step)
    <div class="step"><span class="ic" style="background:{{ $step->bg ?: '#eef3ef' }}">{{ $step->icon }}</span><b>{{ $step->title }}</b><span class="no">{{ $step->number }}</span></div>
   @endforeach
   </div>
   <div class="snav"></div>
  </div>
 </div>
 <div class="marquee" aria-hidden="true"><div class="mtrack" id="mtrack"></div></div>
</div>
