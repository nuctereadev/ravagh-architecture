<!-- FAQ + FORM -->
<section id="faq">
 <div class="wrap faq-grid">
  <div>
   <h2 class="sec" style="margin-top:0">{!! hl_em(setting('faq_title')) !!}</h2>
   <p class="lead">{{ setting('faq_text') }}</p>
   <div class="acc" id="acc">
    @foreach ($faqs as $faq)
     <div class="acc-item {{ $loop->first ? 'open' : '' }}">
      <button type="button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">{{ $faq->question }}<span class="chev">⌄</span></button>
      <div class="acc-body"><p>{{ $faq->answer }}</p></div>
     </div>
    @endforeach
   </div>
  </div>
  <div class="form-card" id="contact">
   <img class="bg" src="{{ asset('images/form-bg.jpg') }}" alt="" aria-hidden="true">
   <div class="in">
    <h3>{{ setting('form_title') }}</h3>
    <p>{{ setting('form_text') }}</p>
    <form id="leadForm" novalidate>
     <label for="fName">نام و نام خانوادگی</label>
     <input id="fName" name="name" type="text" placeholder="{{ setting('form_name_placeholder', 'نام و نام خانوادگی را وارد کنید') }}" autocomplete="name">
     <label for="fPhone">شماره تلفن</label>
     <input id="fPhone" name="phone" type="tel" inputmode="tel" placeholder="{{ setting('form_phone_placeholder', 'شماره تلفن را وارد کنید') }}" autocomplete="tel">
     <button class="btn btn-o" type="submit">{{ setting('form_submit', 'ارسال درخواست') }} <span>←</span></button>
     <div class="form-msg" id="formMsg" role="status"></div>
    </form>
    <p style="margin:16px 0 0;font-size:12.5px">{{ setting('form_note') }}</p>
   </div>
  </div>
 </div>
</section>
