<!-- TESTIMONIALS -->
<section id="voices">
 <div class="wrap">
  <span class="tag"><i></i>{{ setting('voices_tag') }}</span>
  <h2 class="sec">{!! hl_em(setting('voices_title')) !!}</h2>
  <p class="lead" style="max-width:620px">{{ setting('voices_text') }}</p>
  <div class="voice-grid">
   <div class="slider-wrap">
    <div class="slider vslider" data-slider>
     @foreach ($testimonials as $voice)
      <article class="voice">
       <div class="who"><span class="ava" style="background:{{ $voice->avatar_color ?: '#2c4a3c' }}">{{ $voice->initial }}</span><div><b>{{ $voice->name }}</b><small>{{ $voice->role }}</small></div></div>
       <p>{{ $voice->quote }}</p>
       <div class="vmsg"><button type="button" class="play-voice" aria-label="پخش پیام صوتی {{ $voice->name }}">▶</button><div class="wave"></div><time>{{ $voice->duration }}</time></div>
      </article>
     @endforeach
    </div>
    <div class="snav"></div>
   </div>
   <div>
    <img src="{{ image_url(setting('voices_image'), 'voices.jpg') }}" alt="{{ setting('voices_image_alt') }}" style="width:100%;height:180px;object-fit:cover;border-radius:22px;margin-bottom:14px">
   <div class="partners" aria-label="همکاران و تأمین‌کنندگان">
    @foreach ($partners as $partner)
     <span>{{ $partner->name }}</span>
    @endforeach
   </div>
   </div>
  </div>
 </div>
</section>
