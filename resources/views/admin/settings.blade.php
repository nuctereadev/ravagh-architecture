@extends('layouts.admin')

@section('title', 'تنظیمات سایت')

@section('content')
 <p class="muted" style="margin:0 0 16px">متن‌ها، تصاویر و اطلاعات تماس سایت را از این بخش ویرایش کنید. در عنوان‌ها می‌توانید بخش مورد تاکید را بین دو ستاره (**) قرار دهید تا نارنجی و برجسته نمایش داده شود.</p>

 <form method="POST" action="{{ route('admin.settings.update') }}">
  @csrf

  @foreach ($groups as $groupKey => $group)
   <div class="card" style="margin-bottom:16px">
    <div class="set-head">
     <span class="tile">{{ $group['icon'] ?? '⚙' }}</span>
     <b>{{ $group['label'] }}</b>
    </div>
    <div class="form-grid">
     @foreach ($group['fields'] as $key => $field)
      @php($type = $field['type'])
      <div class="field {{ $type === 'textarea' ? 'full' : '' }}">
       <label for="s-{{ $key }}">{{ $field['label'] }}</label>
       @if ($type === 'textarea')
        <textarea id="s-{{ $key }}" name="{{ $key }}" rows="{{ $groupKey === 'footer' || $key === 'catalog_text' ? 4 : 3 }}">{{ old($key, $values[$key] ?? '') }}</textarea>
       @else
        <input id="s-{{ $key }}" type="text" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">
       @endif
      </div>
     @endforeach
    </div>
   </div>
  @endforeach

  <div class="set-save">
   <button class="btn btn-orange" type="submit">✓ ذخیره‌ی همه‌ی تنظیمات</button>
   <span class="muted">تغییرات بلافاصله در سایت اعمال می‌شوند.</span>
  </div>
 </form>
@endsection
