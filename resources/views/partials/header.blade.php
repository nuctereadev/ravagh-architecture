@php($home = route('home'))
<header>
 <div class="wrap hbar">
  <a class="logo" href="{{ $home }}#top" aria-label="{{ setting('site_name', 'استودیو رواق') }}">
   <span class="mark"><svg width="26" height="26" viewBox="0 0 24 24" fill="none"><path d="M5 21V11a7 7 0 0 1 14 0v10" stroke="#f27a12" stroke-width="2.4" stroke-linecap="round"/><path d="M9.5 21v-6.5a2.5 2.5 0 0 1 5 0V21" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/></svg></span>
   <span><b>{{ setting('brand_prefix', 'استودیو') }} <span>{{ setting('brand_main', 'رواق') }}</span></b><small>{{ setting('brand_latin', 'ARCHITECTURE · INTERIOR') }}</small></span>
  </a>
  <nav class="main" aria-label="منوی اصلی">
   <a href="{{ $home }}#top" class="{{ request()->routeIs('home') ? 'on' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M4 11 12 4l8 7v9h-5v-6H9v6H4z" stroke-linejoin="round"/></svg>خانه</a>
   <a href="{{ $home }}#projects" class="{{ request()->routeIs('projects.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M5 21V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v16M15 10h3a1 1 0 0 1 1 1v10M3 21h18M8 7h3M8 11h3M8 15h3"/></svg>پروژه‌ها</a>
   <a href="{{ $home }}#services"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="m12 3 2.2 4.8L19.5 9l-3.9 3.6 1 5.2L12 15.2l-4.6 2.6 1-5.2L4.5 9l5.3-1.2z" stroke-linejoin="round"/></svg>خدمات</a>
   <a href="{{ $home }}#steps"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="5" cy="19" r="2.4"/><circle cx="12" cy="12" r="2.4"/><circle cx="19" cy="5" r="2.4"/><path d="m6.8 17.2 3.4-3.4M13.8 10.2l3.4-3.4"/></svg>روند کار</a>
   <a href="{{ request()->routeIs('magazine.*') ? $home.'#magazine' : $home.'#magazine' }}" class="{{ request()->routeIs('magazine.*') ? 'on' : '' }}"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M5 4h13a1 1 0 0 1 1 1v15H6a1 1 0 0 1-1-1zM5 4v15M9 8h6M9 12h6"/></svg>مجله</a>
   <a href="{{ $home }}#about"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01" stroke-linecap="round"/></svg>درباره ما</a>
   <a href="{{ $home }}#contact"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z" stroke-linejoin="round"/></svg>تماس با ما</a>
  </nav>
  <button class="burger" id="burger" aria-label="باز کردن منو" aria-expanded="false">☰</button>
  <a class="phone" href="tel:{{ setting('phone_link', '+982191004567') }}">
   <span class="ic"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.9"><path d="M5 4h4l2 5-2.5 1.5a12 12 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z" stroke-linejoin="round"/></svg></span>
   <span class="txt"><b>{{ setting('phone_display', '۰۲۱-۹۱۰۰۴۵۶۷') }}</b><small>{{ setting('phone_hours', 'شنبه تا پنجشنبه، ساعت ۹ تا ۱۸') }}</small></span>
  </a>
 </div>
 <div class="drawer" id="drawer">
  <a href="{{ $home }}#top">خانه <span>←</span></a>
  <a href="{{ $home }}#projects">پروژه‌ها <span>←</span></a>
  <a href="{{ $home }}#services">خدمات <span>←</span></a>
  <a href="{{ $home }}#steps">روند کار <span>←</span></a>
  <a href="{{ $home }}#magazine">مجله <span>←</span></a>
  <a href="{{ $home }}#about">درباره ما <span>←</span></a>
  <a href="{{ $home }}#contact">تماس با ما <span>←</span></a>
  <a class="drawer-call" href="tel:{{ setting('phone_link', '+982191004567') }}">☎ تماس:&nbsp;<span dir="ltr">{{ setting('phone_display', '۰۲۱-۹۱۰۰۴۵۶۷') }}</span></a>
 </div>
</header>
