@extends('layouts.admin')

@section('title', 'ورود به پنل مدیریت')

@section('content')
<div class="login-page">
 <div class="login-card">
  <div class="login-side">
   <div>
    <a class="brand" href="{{ route('home') }}">
     <span class="mark"><svg width="28" height="28" viewBox="0 0 24 24" fill="none"><path d="M5 21V11a7 7 0 0 1 14 0v10" stroke="#f27a12" stroke-width="2.4" stroke-linecap="round"/><path d="M9.5 21v-6.5a2.5 2.5 0 0 1 5 0V21" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/></svg></span>
     <span><b>{{ setting('brand_prefix', 'استودیو') }} <span>{{ setting('brand_main', 'رواق') }}</span></b><small>ARCHITECTURE · INTERIOR</small></span>
    </a>
   </div>
   <div>
    <h2>پنل مدیریت <em>استودیو رواق</em></h2>
    <p>از اینجا محتوای سایت را مدیریت کنید: پروژه‌ها، خدمات، روایت کارفرمایان، مطالب مجله و درخواست‌های مشاوره.</p>
    <ul>
     <li><i>◈</i> مدیریت کامل پروژه‌ها و نمونه‌کارها</li>
     <li><i>✎</i> انتشار و ویرایش مطالب مجله دیزاین</li>
     <li><i>✉</i> مشاهده‌ی درخواست‌های مشاوره‌ی ثبت‌شده</li>
     <li><i>⚙</i> ویرایش تنظیمات و متن‌های سایت</li>
    </ul>
   </div>
   <small style="position:relative;z-index:1;color:#9db2a5;font-size:11.5px">© {{ setting('site_name', 'استودیو رواق') }} — پنل مدیریت اختصاصی</small>
  </div>

  <div class="login-form">
   <h1>ورود به پنل مدیریت</h1>
   <p class="lead">برای ادامه، ایمیل و رمز عبور مدیر را وارد کنید.</p>

   @if ($errors->any())
    <div class="login-msg">{{ $errors->first() }}</div>
   @endif

   <form method="POST" action="{{ route('admin.login.attempt') }}">
    @csrf
    <div class="field">
     <label for="email">ایمیل مدیر</label>
     <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@ravaqstudio.ir" required autofocus dir="ltr" autocomplete="username">
    </div>
    <div class="field">
     <label for="password">رمز عبور</label>
     <input id="password" type="password" name="password" placeholder="••••••••••••" required dir="ltr" autocomplete="current-password">
    </div>
    <label class="check" style="margin-bottom:16px"><input type="checkbox" name="remember" value="1"> مرا به خاطر بسپار</label>
    <button class="btn btn-orange" type="submit">ورود به پنل <span>←</span></button>
   </form>
   <a class="login-back" href="{{ route('home') }}">بازگشت به سایت استودیو رواق</a>
  @if (\App\Support\DemoSandbox::enabled())
  <div dir="rtl" style="margin-top:16px;padding:14px 16px;border:1px dashed #b9a88f;border-radius:14px;background:#fbf6ee;font-size:12.5px;line-height:2;color:#4a3b2a;text-align:right">
    <b style="display:block;font-size:13px;margin-bottom:2px">ورود نمایشی (بدون دیتابیس)</b>
    هر تغییری که در پنل بدهید فقط در همین مرورگر می‌ماند و برای دیگران نمایش داده نمی‌شود.
    <div>ایمیل: <code dir="ltr">{{ \App\Support\DemoSandbox::DEMO_EMAIL }}</code> &nbsp;|&nbsp; رمز: <code dir="ltr">{{ \App\Support\DemoSandbox::DEMO_PASSWORD }}</code></div>
    <button type="button" onclick="var f=this.closest('form')||this.form||document.querySelector('.login-form form')||document.querySelector('form');f.email.value='{{ \App\Support\DemoSandbox::DEMO_EMAIL }}';f.password.value='{{ \App\Support\DemoSandbox::DEMO_PASSWORD }}';f.submit();" style="width:100%;margin-top:8px;padding:9px 12px;border:0;border-radius:10px;background:#2f2a24;color:#fff;font:inherit;font-weight:700;cursor:pointer">ورود سریع با حساب دمو</button>
  </div>
  @endif
  </div>
 </div>
</div>
@endsection
