@extends('layouts.app')

@section('title', 'پروژه‌ها | '.setting('site_name', 'استودیو رواق'))
@section('description', 'گالری پروژه‌های معماری و طراحی داخلی استودیو رواق؛ پروژه‌های مسکونی، ویلایی، اداری، تجاری و بازسازی.')

@section('content')
<main>
 <section class="page-hero">
  <div class="wrap">
   <div class="crumbs">
    <a href="{{ route('home') }}">خانه</a><span class="sep">/</span><span>پروژه‌ها</span>
   </div>
   <span class="tag"><i></i>کارنامه‌ی استودیو رواق</span>
   <h1>همه‌ی <em>پروژه‌های</em> ما</h1>
   <p class="lead">{{ setting('projects_text') }}</p>

   <div class="proj-head" style="margin-top:26px">
    <div class="filters" role="tablist" aria-label="فیلتر پروژه‌ها">
     <button class="on" data-filter="all" type="button">همه پروژه‌ها</button>
     <button data-filter="villa" type="button">ویلایی و مسکونی</button>
     <button data-filter="office" type="button">اداری و تجاری</button>
     <button data-filter="reno" type="button">بازسازی و نوسازی</button>
    </div>
   </div>

   <div class="proj-page-grid" id="projGrid">
    @forelse ($projects as $project)
     <article class="proj" data-cat="{{ $project->category }}">
      <img src="{{ image_url($project->image, 'hero.jpg') }}" alt="{{ $project->alt }}">
      <div class="shade"></div>
      <div class="meta"><small>{{ $project->category_label }}</small><h3>{{ $project->title }}</h3></div>
      <a class="go" href="{{ route('home') }}#contact" aria-label="مشاوره پروژه‌ای شبیه {{ $project->title }}">↙</a>
     </article>
    @empty
     <div class="empty-box">هنوز پروژه‌ای ثبت نشده است.</div>
    @endforelse
   </div>
  </div>
 </section>

 <section style="padding-top:34px">
  <div class="wrap" style="text-align:center">
   <p class="lead" style="margin:0 auto 16px;max-width:600px">پروژه‌ی بعدی می‌تواند فضای شما باشد؛ برای دریافت برآورد اولیه با ما تماس بگیرید.</p>
   <a class="btn btn-o" href="{{ route('home') }}#contact">{{ setting('footer_cta_btn', 'مشاوره رایگان') }} <span>←</span></a>
  </div>
 </section>
</main>
@endsection
