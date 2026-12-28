@php($home = route('home'))
<footer>
 <div class="wrap">
  <div class="foot">
   <div class="foot-top">
    <div>
     <h3>{!! hl_em(setting('footer_cta_title', 'فضای بعدی‌تان را با **رواق** بسازید')) !!}</h3>
     <p>{{ setting('footer_cta_text') }}</p>
    </div>
    <div class="foot-actions">
     <a class="btn btn-o" href="{{ $home }}#contact">{{ setting('footer_cta_btn', 'مشاوره رایگان') }} <span>←</span></a>
     <a class="btn btn-ghost-light" href="tel:{{ setting('phone_link', '+982191004567') }}">☎ <span dir="ltr">{{ setting('phone_display', '۰۲۱-۹۱۰۰۴۵۶۷') }}</span></a>
    </div>
   </div>
   <div class="foot-grid">
    <div>
     <a class="logo" href="{{ $home }}#top" style="margin-bottom:16px">
      <span class="mark" style="background:rgba(255,255,255,.1)"><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M5 21V11a7 7 0 0 1 14 0v10" stroke="#f27a12" stroke-width="2.4" stroke-linecap="round"/><path d="M9.5 21v-6.5a2.5 2.5 0 0 1 5 0V21" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/></svg></span>
      <span><b style="color:#fff">{{ setting('brand_prefix', 'استودیو') }} <span>{{ setting('brand_main', 'رواق') }}</span></b><small style="color:#a9bcb0">{{ setting('brand_latin', 'ARCHITECTURE · INTERIOR') }}</small></span>
     </a>
     <p>{{ setting('footer_about') }}</p>
     <div class="licenses"><span>{{ setting('footer_license_1', 'نماد اعتماد الکترونیکی') }}</span><span>{{ setting('footer_license_2', 'درگاه پرداخت امن') }}</span></div>
    </div>
    <div>
     <h4>خدمات <em>تخصصی</em></h4>
     <ul>
      <li><a href="{{ $home }}#services">طراحی معماری و کانسپت فضا</a></li>
      <li><a href="{{ $home }}#services">بازسازی و نوسازی صفر تا صد</a></li>
      <li><a href="{{ $home }}#services">چیدمان و دکوراسیون داخلی</a></li>
      <li><a href="{{ $home }}#services">مدل‌سازی و رندرینگ سه‌بعدی</a></li>
      <li><a href="{{ $home }}#services">نظارت و پیمان مدیریت</a></li>
     </ul>
    </div>
    <div>
     <h4>دسترسی <em>سریع</em></h4>
     <ul>
      <li><a href="{{ $home }}#top">صفحه اصلی</a></li>
      <li><a href="{{ route('projects.index') }}">گالری پروژه‌ها و کارنامه</a></li>
      <li><a href="{{ $home }}#about">درباره استودیو رواق</a></li>
      <li><a href="{{ route('magazine.index') }}">مجله و تحلیل ترندهای دیزاین</a></li>
      <li><a href="{{ $home }}#contact">ارتباط و رزرو حضوری</a></li>
     </ul>
    </div>
    <div>
     <h4>شفافیت و <em>پشتیبانی</em></h4>
     <ul>
      <li><a href="{{ $home }}#steps">مراحل پنج‌گانه روند همکاری</a></li>
      <li><a href="{{ $home }}#faq">برآورد هزینه‌ها و صورت‌وضعیت</a></li>
      <li><a href="{{ $home }}#faq">پرسش‌های متداول کارفرمایان</a></li>
      <li><a href="{{ $home }}#faq">شرایط قرارداد و تضمین حسن اجرا</a></li>
      <li><a href="{{ $home }}#contact">ثبت بازخورد و انتقادات</a></li>
     </ul>
    </div>
    <div>
     <h4>موقعیت و <em>ساعت کاری</em></h4>
     <div class="contact-line"><span>◎</span><div><b style="color:#fff">نشانی دفتر مرکزی:</b><br>{{ setting('address') }}</div></div>
     <div class="contact-line"><span>◷</span><div><b style="color:#fff">ساعات پاسخ‌گویی مراجعین:</b><br>{{ setting('work_hours_1') }}<br>{{ setting('work_hours_2') }}</div></div>
     <div class="contact-line"><span>✉</span><div dir="ltr" style="text-align:right">{{ setting('email') }}</div></div>
     <div class="contact-line"><span>☎</span><div dir="ltr" style="text-align:right">{{ setting('phone_display') }}</div></div>
     <div class="socials">
      <a href="{{ setting('social_instagram', '#top') }}" aria-label="اینستاگرام استودیو رواق"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r=".6" fill="currentColor"/></svg></a>
      <a href="{{ setting('social_linkedin', '#top') }}" aria-label="لینکدین استودیو رواق"><svg width="19" height="19" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3zM9 9h3.8v1.7h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.7 4.8 6.1V21h-4v-5.5c0-1.3 0-3-1.9-3s-2.2 1.4-2.2 2.9V21H9z"/></svg></a>
      <a class="hot" href="{{ setting('social_telegram', '#top') }}" aria-label="تلگرام استودیو رواق"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M21.9 4.4 18.8 19c-.2 1-.8 1.3-1.7.8l-4.7-3.5-2.3 2.2c-.3.3-.5.5-1 .5l.4-4.8 8.7-7.9c.4-.3-.1-.5-.6-.2L7 13.2 2.4 11.8c-1-.3-1-1 .2-1.5l18-6.9c.8-.3 1.6.2 1.3 1Z"/></svg></a>
      <a href="{{ setting('social_whatsapp', '#top') }}" aria-label="واتساپ استودیو رواق"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 11.5a8.5 8.5 0 0 1-12.4 7.5L3 21l2.1-5.4A8.5 8.5 0 1 1 21 11.5Z" stroke-linejoin="round"/><path d="M9 8.5c.5 2.5 4 6 6.5 6.5l1-1.5 2.5 1c-.3 1.5-1.3 2-2.8 1.8C11.5 15.5 8 12 7.7 7.3 7.6 5.8 8.2 4.8 9.7 4.5l1 2.5L9 8.5Z" fill="currentColor" stroke="none"/></svg></a>
     </div>
    </div>
   </div>
   <div class="foot-bottom">
    <span>{{ setting('copyright') }}</span>
    <span>{{ setting('footer_legal') }}</span>
   </div>
  </div>
 </div>
</footer>
