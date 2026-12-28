@extends('layouts.admin')

@section('title', 'داشبورد')

@section('content')
 <div class="hello">
  <div>
   <h2>سلام، مدیر {{ setting('brand_main', 'رواق') }} 👋</h2>
   <p>خلاصه‌ای از وضعیت سایت و درخواست‌های مشاوره در یک نگاه.</p>
  </div>
  <a class="btn btn-sm" href="{{ route('home') }}" target="_blank">↗ مشاهده سایت</a>
 </div>

 <div class="grid cols-4" style="margin-bottom:16px">
  <div class="stat o">
   <span class="tile">✉</span>
   <div><b>{{ fa_number($unread) }}</b><span>درخواست جدید</span><div class="sub">خوانده‌نشده</div></div>
  </div>
  <div class="stat">
   <span class="tile">▤</span>
   <div><b>{{ fa_number($total) }}</b><span>کل درخواست‌ها</span><div class="sub">ثبت‌شده در سایت</div></div>
  </div>
  <div class="stat">
   <span class="tile">◈</span>
   <div><b>{{ fa_number($counts['activeProjects']) }}</b><span>پروژه فعال</span><div class="sub">از {{ fa_number($counts['projects']) }} پروژه</div></div>
  </div>
  <div class="stat">
   <span class="tile">✎</span>
   <div><b>{{ fa_number($counts['articles']) }}</b><span>مطلب مجله</span><div class="sub">منتشرشده</div></div>
  </div>
 </div>

 <div class="grid cols-4" style="margin-bottom:22px">
  <a class="jump" href="{{ route('admin.resources.create', 'projects') }}"><span class="tile">＋</span><span><b>افزودن پروژه</b><small>ثبت نمونه‌کار جدید</small></span><span class="arr">←</span></a>
  <a class="jump" href="{{ route('admin.resources.create', 'articles') }}"><span class="tile">✎</span><span><b>مطلب جدید مجله</b><small>انتشار مقاله‌ی تازه</small></span><span class="arr">←</span></a>
  <a class="jump" href="{{ route('admin.messages.index') }}"><span class="tile">✉</span><span><b>درخواست‌های مشاوره</b><small>{{ fa_number($unread) }} مورد خوانده‌نشده</small></span><span class="arr">←</span></a>
  <a class="jump" href="{{ route('admin.settings.edit') }}"><span class="tile">⚙</span><span><b>تنظیمات سایت</b><small>متن‌ها، تماس و فوتر</small></span><span class="arr">←</span></a>
 </div>

 <div class="split">
  <div class="card pad0">
   <div style="padding:18px 20px 4px" class="actions between">
    <h2 class="sec" style="margin:0"><span class="bar"></span>آخرین درخواست‌های مشاوره</h2>
    <a class="btn btn-sm" href="{{ route('admin.messages.index') }}">همه درخواست‌ها</a>
   </div>
   <div style="overflow-x:auto">
    <table class="tbl">
     <thead><tr><th>نام</th><th>شماره تماس</th><th>تاریخ</th><th>وضعیت</th><th></th></tr></thead>
     <tbody>
      @forelse ($messages as $message)
       <tr>
        <td>
         <span class="ttl"><span class="ic-tile">{{ mb_substr($message->name, 0, 1) }}</span><span>{{ $message->name }}@unless ($message->is_read) <span class="pill new">جدید</span>@endunless</span></span>
        </td>
        <td dir="ltr" style="text-align:right;font-weight:600">{{ $message->phone }}</td>
        <td class="muted">{{ $message->created_at?->format('Y-m-d H:i') }}</td>
        <td><span class="pill {{ $message->is_read ? 'off' : 'new' }}">{{ $message->is_read ? 'خوانده‌شده' : 'جدید' }}</span></td>
        <td><a class="btn btn-sm" href="{{ route('admin.messages.show', $message) }}">مشاهده</a></td>
       </tr>
      @empty
       <tr><td colspan="5" class="muted" style="text-align:center;padding:26px">هنوز درخواستی ثبت نشده است.</td></tr>
      @endforelse
     </tbody>
    </table>
   </div>
  </div>

  <div class="card">
   <h2 class="sec"><span class="bar"></span>محتوای سایت</h2>
   <div style="display:flex;flex-direction:column;gap:8px">
    @foreach (config('admin.resources') as $key => $res)
     <a class="jump" href="{{ route('admin.resources.index', $key) }}" style="box-shadow:none;padding:10px 12px">
      <span class="tile" style="width:36px;height:36px;font-size:15px">{{ $res['icon'] ?? '•' }}</span>
      <span><b>{{ $res['label'] }}</b><small>{{ fa_number($res['model']::count()) }} مورد</small></span>
      <span class="arr">←</span>
     </a>
    @endforeach
   </div>
  </div>
 </div>
@endsection
