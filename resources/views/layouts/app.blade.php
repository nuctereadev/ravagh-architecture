<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="color-scheme" content="light">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="data:,">
<title>@yield('title', setting('meta_title', 'استودیو رواق | معماری و طراحی داخلی'))</title>
<meta name="description" content="@yield('description', setting('meta_description', ''))">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
<link rel="stylesheet" href="{{ asset('css/shop.css') }}">
@stack('head')
</head>
<body>

@include('partials.header')

@yield('content')

@include('partials.footer')
@include('partials.bottombar')

<script>
window.RAVAG = {!! json_encode([
    'marquee' => array_values(array_filter(array_map('trim', explode(',', (string) setting('marquee_items', ''))))),
    'catalog' => (string) setting('catalog_text', ''),
    'contactUrl' => route('contact.store'),
    'csrf' => csrf_token(),
    'videoHint' => (string) setting('video_hint', ''),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!};
</script>
<script src="{{ asset('js/site.js') }}"></script>
@stack('scripts')
</body>
</html>
