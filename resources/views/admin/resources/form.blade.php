@extends('layouts.admin')

@section('title', ($item ? 'ویرایش' : 'افزودن').' '.$config['singular'])

@section('content')
 <div class="actions between" style="margin-bottom:16px">
  <p class="muted" style="margin:0">{{ $item ? 'در حال ویرایش: '.$item->{$config['title_field']} : 'ثبت '.$config['singular'].' جدید در '.$config['label'] }}</p>
  <a class="btn btn-sm" href="{{ route('admin.resources.index', $resource) }}">→ بازگشت به فهرست</a>
 </div>

 <form class="card form-card" method="POST"
       action="{{ $item ? route('admin.resources.update', [$resource, $item->id]) : route('admin.resources.store', $resource) }}">
  @csrf
  @if ($item)
   @method('PUT')
  @endif

  <div class="form-grid">
   @foreach ($config['fields'] as $key => $field)
    @php
     $value = old($key, $item?->{$key});
     $type = $field['type'];
     $full = in_array($type, ['textarea', 'image', 'select']) ? 'full' : '';
    @endphp
    <div class="field {{ $full }}">
     @if ($type === 'bool')
      <label class="check">
       <input type="hidden" name="{{ $key }}" value="0">
       <input type="checkbox" name="{{ $key }}" value="1" @checked($value)>
       {{ $field['label'] }}
      </label>
     @elseif ($type === 'image')
      <label>{{ $field['label'] }}</label>
      <input type="hidden" name="{{ $key }}" value="{{ $value ?: ($field['default'] ?? '') }}">
      <div class="img-pick">
       @foreach ($field['options'] ?? [] as $opt => $label)
        <label>
         <input type="radio" name="{{ $key }}" value="{{ $opt }}" @checked(($value ?: ($field['default'] ?? '')) === $opt)>
         <img src="{{ asset('images/'.$opt) }}" alt="{{ $opt }}" loading="lazy">
         <span>{{ $opt }}</span>
        </label>
       @endforeach
      </div>
     @elseif ($type === 'textarea')
      <label for="f-{{ $key }}">{{ $field['label'] }}</label>
      <textarea id="f-{{ $key }}" name="{{ $key }}" rows="5">{{ $value }}</textarea>
     @elseif ($type === 'select')
      <label for="f-{{ $key }}">{{ $field['label'] }}</label>
      <select id="f-{{ $key }}" name="{{ $key }}">
       @foreach ($field['options'] as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected($value === $optionValue)>{{ $optionLabel }}</option>
       @endforeach
      </select>
     @elseif ($type === 'number')
      <label for="f-{{ $key }}">{{ $field['label'] }}</label>
      <input id="f-{{ $key }}" type="number" name="{{ $key }}" value="{{ $value ?? 0 }}" dir="ltr">
     @else
      <label for="f-{{ $key }}">{{ $field['label'] }}</label>
      <input id="f-{{ $key }}" type="text" name="{{ $key }}" value="{{ $value }}" @if (! empty($field['required'])) required @endif>
     @endif
    </div>
   @endforeach
  </div>

  <div class="actions" style="margin-top:10px;padding-top:16px;border-top:1px solid var(--line)">
   <button class="btn btn-orange" type="submit">✓ ذخیره {{ $config['singular'] }}</button>
   <a class="btn" href="{{ route('admin.resources.index', $resource) }}">انصراف</a>
  </div>
 </form>
@endsection
