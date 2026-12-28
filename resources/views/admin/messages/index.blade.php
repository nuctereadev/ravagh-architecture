@extends('layouts.admin')

@section('title', 'درخواست‌های مشاوره')

@section('content')
 <div class="actions between" style="margin-bottom:16px">
  <p class="muted" style="margin:0">درخواست‌هایی که از فرم مشاوره‌ی سایت ثبت شده‌اند.</p>
  <div class="actions" style="margin:0">
   <a class="btn btn-sm {{ request()->boolean('unread') ? 'btn-primary' : '' }}" href="{{ route('admin.messages.index', ['unread' => 1]) }}">فقط خوانده‌نشده‌ها</a>
   <a class="btn btn-sm {{ request()->boolean('unread') ? '' : 'btn-primary' }}" href="{{ route('admin.messages.index') }}">همه</a>
  </div>
 </div>

 <div class="table-wrap">
  <table class="tbl">
   <thead><tr><th>نام</th><th>شماره تماس</th><th>تاریخ ثبت</th><th>وضعیت</th><th style="width:150px">عملیات</th></tr></thead>
   <tbody>
    @forelse ($messages as $message)
     <tr>
      <td>
       <span class="ttl">
        <span class="ic-tile">{{ mb_substr($message->name, 0, 1) }}</span>
        <span>{{ $message->name }}@unless ($message->is_read) <span class="pill new">جدید</span>@endunless</span>
       </span>
      </td>
      <td dir="ltr" style="text-align:right;font-weight:600">{{ $message->phone }}</td>
      <td class="muted">{{ $message->created_at?->format('Y-m-d H:i') }}</td>
      <td><span class="pill {{ $message->is_read ? 'off' : 'new' }}">{{ $message->is_read ? 'خوانده‌شده' : 'جدید' }}</span></td>
      <td>
       <div class="actions" style="gap:6px">
        <a class="btn btn-sm" href="{{ route('admin.messages.show', $message) }}">مشاهده</a>
        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('این درخواست حذف شود؟')">
         @csrf @method('DELETE')
         <button class="btn btn-sm btn-danger" type="submit">حذف</button>
        </form>
       </div>
      </td>
     </tr>
    @empty
     <tr><td colspan="5" class="muted" style="text-align:center;padding:30px">درخواستی پیدا نشد.</td></tr>
    @endforelse
   </tbody>
  </table>
 </div>

 {{ $messages->links('partials.pagination') }}
@endsection
