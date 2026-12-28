<!-- SERVICES -->
<section id="services">
 <div class="wrap">
  <div class="center">
   <h2 class="sec">{!! hl_em(setting('services_title')) !!}</h2>
   <p class="lead">{{ setting('services_text') }}</p>
  </div>
  <div class="slider-wrap">
   <div class="slider svc-grid" data-slider>
    @foreach ($services as $service)
     <article class="svc {{ $service->is_hot ? 'hot' : '' }}"><span class="ic">{{ $service->icon }}</span><h3>{{ $service->title }}</h3><p>{{ $service->description }}</p><div class="row"><a href="#contact">{{ setting('services_link', 'مشاوره تخصصی') }}</a><button class="arrow" data-goto="#contact" aria-label="درخواست مشاوره {{ $service->title }}">↙</button></div></article>
    @endforeach
   </div>
   <div class="snav"></div>
  </div>
 </div>
</section>
