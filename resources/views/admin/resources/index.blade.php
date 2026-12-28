@extends('layouts.admin')

@section('title', $config['label'])

@section('content')
 @php
  $fields = $config['fields'];
  $imageKey = collect($fields)->search(fn ($f) => ($f['type'] ?? null) === 'image');
  $iconKey = collect($fields)->search(fn ($f) => in_array($f['label'] ?? '', ['آیکون (کاراکتر مثل ▦ یا ⬡)', 'آیکون (کاراکتر مثل ◎ یا ✓)', 'آیکون (کاراکتر مثل ✎ یا ❧)'], true));
  $subKey = collect($fields)->search(fn ($f) => in_array($f['label'] ?? '', ['توضیح کوتاه', 'برچسب دسته روی کاور (مثلاً مسکونی · نیاوران، ۱۴۰۴)', 'معرفی کوتاه (مثلاً مالک پنت‌هاوس نیاوران)', 'دسته‌بندی (مثلاً روانشناسی فضا)', 'متن کوتاه'], true));
 @endphp

 <div class="actions between" style="margin-bottom:16px">
  <p class="muted" style="margin:0">مدیریت {{ $config['label'] }} — {{ fa_number($items->total()) }} مورد ثبت شده است.</p>
  <a class="btn btn-orange" href="{{ route('admin.resources.create', $resource) }}">＋ افزودن {{ $config['singular'] }}</a>
 </div>

 <div class="table-wrap">
  <table class="tbl">
   <thead>
    <tr>
     <th style="width:70px">ردیف</th>
     <th>{{ $config['label'] }}</th>
     <th>وضعیت</th>
     <th>ترتیب</th>
     <th style="width:170px">عملیات</th>
    </tr>
   </thead>
   <tbody>
    @forelse ($items as $item)
     <tr>
      <td class="muted">#{{ fa_number($item->id) }}</td>
      <td>
       <span class="ttl">
        @if ($imageKey && $item->{$imageKey})
         <img class="thumb" src="{{ image_url($item->{$imageKey}) }}" alt="">
        @elseif ($iconKey && $item->{$iconKey})
         <span class="ic-tile">{{ $item->{$iconKey} }}</span>
        @endif
        <span>
         {{ $item->{$config['title_field']} }}
         @if ($subKey && $item->{$subKey})<small>{{ \Illuminate\Support\Str::limit($item->{$subKey}, 70) }}</small>@endif
        </span>
       </span>
      </td>
      <td>
       @if ($item->is_active)
        <span class="pill">نمایش</span>
       @else
        <span class="pill off">پنهان</span>
       @endif
       @if (isset($fields['is_hot']) && $item->is_hot)<span class="pill orange">ویژه</span>@endif
       @if (isset($fields['is_featured']) && $item->is_featured)<span class="pill orange">مطلب ویژه</span>@endif
      </td>
      <td class="muted">{{ fa_number($item->sort_order) }}</td>
      <td>
       <div class="actions" style="gap:6px">
        <a class="btn btn-sm" href="{{ route('admin.resources.edit', [$resource, $item->id]) }}">ویرایش</a>
        <form method="POST" action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}" onsubmit="return confirm('این مورد حذف شود؟')">
         @csrf @method('DELETE')
         <button class="btn btn-sm btn-danger" type="submit">حذف</button>
        </form>
       </div>
      </td>
     </tr>
    @empty
     <tr><td colspan="5" class="muted" style="text-align:center;padding:30px">موردی ثبت نشده است.</td></tr>
    @endforelse
   </tbody>
  </table>
 </div>

 {{ $items->links('partials.pagination') }}
@endsection
