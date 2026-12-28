<!-- PROJECTS -->
<section id="projects">
 <div class="wrap">
  <div class="proj-head">
   <div>
    <h2 class="sec" style="margin-top:0">{!! hl_em(setting('projects_title')) !!}</h2>
    <p class="lead" style="max-width:560px">{{ setting('projects_text') }}</p>
   </div>
   <div class="filters" role="tablist" aria-label="فیلتر پروژه‌ها">
    <button class="on" data-filter="all" type="button">همه پروژه‌ها</button>
    <button data-filter="villa" type="button">ویلایی و مسکونی</button>
    <button data-filter="office" type="button">اداری و تجاری</button>
    <button data-filter="reno" type="button">بازسازی و نوسازی</button>
   </div>
  </div>
  <div class="slider-wrap">
   <div class="slider proj-grid" data-slider id="projGrid">
    @foreach ($projects as $project)
     <article class="proj" data-cat="{{ $project->category }}"><img src="{{ image_url($project->image, 'hero.jpg') }}" alt="{{ $project->alt }}"><div class="shade"></div><div class="meta"><small>{{ $project->category_label }}</small><h3>{{ $project->title }}</h3></div><button class="go" data-goto="#contact" aria-label="مشاوره پروژه‌ای شبیه {{ $project->title }}">↙</button></article>
    @endforeach
   </div>
   <div class="snav"></div>
  </div>
  <div class="all-link"><a class="btn btn-w" href="{{ route('projects.index') }}">{{ setting('projects_more_btn', 'همه پروژه‌ها') }} <span>←</span></a></div>
 </div>
</section>
