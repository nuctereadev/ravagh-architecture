@extends('layouts.admin')

@section('title', 'جزئیات درخواست')

@section('content')
 <div class="actions between" style="margin-bottom:16px">
  <a class="btn btn-sm" href="{{ route('admin.messages.index') }}">→ بازگشت به فهرست درخواست‌ها</a>
 </div>

 <div class="card" style="max-width:760px">
  <div class="msg-hero">
   <span class="ava">{{ mb_substr($message->name, 0, 1) }}</span>
   <div>
    <h2>{{ $message->name }}</h2>
    <small>درخواست مشاوره از فرم صفحه‌ی اصلی — {{ $message->created_at?->format('Y-m-d H:i') }}</small>
   </div>
   <span class="pill {{ $message->is_read ? 'off' : 'new' }}" style="margin-inline-start:auto">{{ $message->is_read ? 'خوانده‌شده' : 'جدید' }}</span>
  </div>

  <div class="info-row">
   <span class="info-chip"><b>شماره تماس:</b> <a href="tel:{{ $message->phone }}">{{ $message->phone }}</a></span>
   <span class="info-chip"><b>تاریخ ثبت:</b> {{ $message->created_at?->format('Y-m-d H:i') }}</span>
   @if ($message->ip)
    <span class="info-chip"><b>IP:</b> <span dir="ltr">{{ $message->ip }}</span></span>
   @endif
  </div>

  @if ($message->message)
   <div style="background:#f7f9f7;border:1px solid var(--line);border-radius:13px;padding:14px 16px;margin-top:6px;white-space:pre-line">{{ $message->message }}</div>
  @else
   <div style="background:#f7f9f7;border:1px solid var(--line);border-radius:13px;padding:14px 16px;margin-top:6px;color:var(--mut)">کاربر درخواست تماس مشاوره داده است. برای هماهنگی با شماره‌ی بالا تماس بگیرید.</div>
  @endif

  <div class="actions" style="margin-top:18px;padding-top:16px;border-top:1px solid var(--line)">
   <a class="btn btn-orange btn-sm" href="tel:{{ $message->phone }}">☎ تماس با {{ $message->name }}</a>
   <form method="POST" action="{{ route('admin.messages.toggle', $message) }}">@csrf
    <button class="btn btn-sm" type="submit">{{ $message->is_read ? 'علامت‌گذاری به‌عنوان خوانده‌نشده' : 'علامت‌گذاری به‌عنوان خوانده‌شده' }}</button>
   </form>
   <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('این درخواست حذف شود؟')">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-danger" type="submit">حذف درخواست</button>
   </form>
  </div>
 </div>
@endsection
