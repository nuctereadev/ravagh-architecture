<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" href="data:,">
<title>@yield('title', 'پنل مدیریت') | {{ setting('site_name', 'استودیو رواق') }}</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
<style>
:root{
  --green:#22392f; --green2:#2c4a3c; --green3:#16281f; --green-soft:#e9f0eb;
  --orange:#f27a12; --orange-d:#d96406; --orange-soft:#fdf0e3;
  --ink:#1d2420; --mut:#6a7770; --bg:#f2f5f2; --card:#fff; --line:#e2e8e3;
  --shadow:0 10px 30px rgba(34,57,47,.07); --radius:18px;
}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--ink);font-family:Vazirmatn,Tahoma,sans-serif;font-size:14.5px;line-height:1.9}
a{color:inherit;text-decoration:none}
button{font-family:inherit}
img{max-width:100%;display:block}

/* shell */
.shell{display:flex;min-height:100vh;align-items:stretch}
.side{width:268px;flex-shrink:0;background:linear-gradient(180deg,var(--green2) 0%,var(--green) 45%,var(--green3) 100%);color:#fff;padding:22px 16px 20px;display:flex;flex-direction:column;gap:6px;position:sticky;top:0;height:100vh;overflow-y:auto}
.side::-webkit-scrollbar{width:5px}
.side::-webkit-scrollbar-thumb{background:rgba(255,255,255,.18);border-radius:10px}
.brand{display:flex;align-items:center;gap:11px;padding:4px 8px 18px;margin-bottom:6px;border-bottom:1px solid rgba(255,255,255,.1)}
.brand .mark{width:44px;height:44px;border-radius:13px;background:rgba(255,255,255,.12);display:grid;place-items:center;flex-shrink:0}
.brand b{font-size:16px;display:block;line-height:1.5}
.brand b span{color:var(--orange)}
.brand small{display:block;font-size:10px;letter-spacing:.5px;color:#a9bcb0;font-family:Arial,sans-serif}
.side .lbl{font-size:11px;color:#9db2a5;margin:14px 10px 4px;letter-spacing:.2px}
.snav{display:flex;flex-direction:column;gap:3px}
.snav a,.snav button{display:flex;align-items:center;gap:10px;padding:10px 12px;border-radius:11px;font-size:13.8px;font-weight:600;color:#dbe6df;background:transparent;border:0;cursor:pointer;text-align:right;width:100%;transition:.18s}
.snav a .ic,.snav button .ic{width:26px;height:26px;border-radius:8px;background:rgba(255,255,255,.08);display:grid;place-items:center;font-size:13px;flex-shrink:0}
.snav a:hover,.snav button:hover{background:rgba(255,255,255,.09);color:#fff}
.snav a.on{background:linear-gradient(90deg,var(--orange),var(--orange-d));color:#fff;box-shadow:0 8px 20px rgba(242,122,18,.35)}
.snav a.on .ic{background:rgba(255,255,255,.2)}
.snav .cnt{margin-inline-start:auto;font-size:11.5px;font-weight:700;background:rgba(255,255,255,.12);color:#fff;min-width:24px;height:22px;padding:0 7px;border-radius:20px;display:inline-flex;align-items:center;justify-content:center}
.snav a.on .cnt{background:rgba(255,255,255,.25)}
.snav .cnt.new{background:#ff6b57;color:#fff;box-shadow:0 0 0 3px rgba(255,107,87,.25)}
.side-foot{margin-top:auto;padding-top:16px;display:flex;flex-direction:column;gap:8px;border-top:1px solid rgba(255,255,255,.1)}
.side-foot a,.side-foot button{display:flex;align-items:center;justify-content:center;gap:8px;padding:10px 12px;border-radius:11px;font-size:13px;font-weight:700;border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.06);color:#fff;cursor:pointer;transition:.18s}
.side-foot a:hover,.side-foot button:hover{background:rgba(255,255,255,.14)}
.side-foot .logout:hover{background:rgba(255,107,87,.22);border-color:rgba(255,107,87,.5)}

.main{flex:1;min-width:0;display:flex;flex-direction:column}
.topbar{position:sticky;top:0;z-index:20;background:rgba(242,245,242,.88);backdrop-filter:blur(8px);border-bottom:1px solid var(--line);padding:14px 28px;display:flex;align-items:center;gap:14px;justify-content:space-between;flex-wrap:wrap}
.topbar .crumb{font-size:12.5px;color:var(--mut);display:flex;align-items:center;gap:7px}
.topbar .crumb b{color:var(--green);font-weight:700}
.topbar h1{margin:0;font-size:20px;font-weight:800;color:var(--green);line-height:1.6}
.topbar .who{display:flex;align-items:center;gap:10px}
.topbar .who .ava{width:38px;height:38px;border-radius:12px;background:linear-gradient(135deg,var(--orange),var(--orange-d));color:#fff;display:grid;place-items:center;font-weight:800;font-size:16px}
.topbar .who small{display:block;font-size:11px;color:var(--mut);line-height:1.4}
.topbar .who b{font-size:13px;line-height:1.5}
.content{padding:26px 28px 60px;max-width:1240px;width:100%;margin:0 auto}

/* generic */
.card{background:var(--card);border:1px solid var(--line);border-radius:var(--radius);padding:22px;box-shadow:var(--shadow)}
.card.pad0{padding:0;overflow:hidden}
h2.sec{font-size:16.5px;font-weight:800;color:var(--green);margin:0 0 14px;display:flex;align-items:center;gap:8px}
h2.sec .bar{width:5px;height:20px;border-radius:6px;background:var(--orange);display:inline-block}
.grid{display:grid;gap:16px}
.cols-2{grid-template-columns:repeat(2,minmax(0,1fr))}
.cols-3{grid-template-columns:repeat(3,minmax(0,1fr))}
.cols-4{grid-template-columns:repeat(4,minmax(0,1fr))}
.split{display:grid;grid-template-columns:1.55fr 1fr;gap:16px;align-items:start}

.btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:40px;padding:6px 17px;border-radius:11px;border:1px solid var(--line);background:#fff;font-weight:700;font-size:13.5px;cursor:pointer;font-family:inherit;transition:.18s;color:var(--ink)}
.btn:hover{border-color:var(--green2);color:var(--green)}
.btn-primary{background:linear-gradient(90deg,var(--green2),var(--green));border-color:var(--green);color:#fff;box-shadow:0 8px 20px rgba(34,57,47,.22)}
.btn-primary:hover{filter:brightness(1.1);color:#fff}
.btn-orange{background:linear-gradient(90deg,var(--orange),var(--orange-d));border-color:var(--orange-d);color:#fff;box-shadow:0 8px 20px rgba(242,122,18,.3)}
.btn-orange:hover{color:#fff;filter:brightness(1.05)}
.btn-danger{color:#b3261e;border-color:#f2cfcb;background:#fff}
.btn-danger:hover{background:#fdf0ef;color:#b3261e;border-color:#eab3ae}
.btn-sm{min-height:33px;padding:2px 11px;font-size:12.5px;border-radius:9px}
.actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.actions.between{justify-content:space-between}

label{display:block;font-weight:700;font-size:12.8px;margin-bottom:6px;color:#34423b}
input[type=text],input[type=email],input[type=password],input[type=number],textarea,select{width:100%;padding:10px 12px;border:1px solid #d3ddd6;border-radius:11px;font:inherit;font-size:13.5px;background:#fbfcfb;color:var(--ink);transition:.18s}
input:focus,textarea:focus,select:focus{outline:0;border-color:var(--orange);background:#fff;box-shadow:0 0 0 3px rgba(242,122,18,.13)}
textarea{min-height:110px;resize:vertical;line-height:2}
.field{margin-bottom:15px}
.field .hint{font-size:11.5px;color:var(--mut);margin-top:4px}
.check{display:flex;align-items:center;gap:9px;font-weight:700;font-size:13.5px;background:#f7f9f7;border:1px solid var(--line);border-radius:11px;padding:10px 12px;cursor:pointer}
.check input{width:17px;height:17px;accent-color:var(--orange)}
.status{background:#e9f4ec;border:1px solid #bfdcc8;color:#1f5a37;padding:11px 15px;border-radius:12px;margin-bottom:18px;font-weight:600;display:flex;gap:8px;align-items:center}
.errors{background:#fdf0ef;border:1px solid #f0cdca;color:#a0231c;padding:11px 15px;border-radius:12px;margin-bottom:18px;font-weight:600}
.errors ul{margin:0;padding-inline-start:18px}
.muted{color:var(--mut);font-size:12.5px}
.pill{display:inline-flex;align-items:center;gap:5px;padding:2px 10px;border-radius:20px;font-size:11.5px;font-weight:700;background:var(--green-soft);color:var(--green2)}
.pill.new{background:#ffece8;color:#c23c25}
.pill.orange{background:var(--orange-soft);color:var(--orange-d)}
.pill.off{background:#eef0ee;color:#7b8781}

/* dashboard */
.hello{display:flex;justify-content:space-between;align-items:flex-end;gap:14px;flex-wrap:wrap;margin-bottom:18px}
.hello h2{margin:0;font-size:21px;font-weight:800;color:var(--green)}
.hello p{margin:2px 0 0;color:var(--mut);font-size:13px}
.stat{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:18px 18px 16px;display:flex;align-items:center;gap:14px;box-shadow:var(--shadow);position:relative;overflow:hidden}
.stat::before{content:"";position:absolute;inset-inline-start:0;top:0;bottom:0;width:4px;background:var(--green2);opacity:.85}
.stat.o::before{background:var(--orange)}
.stat.r::before{background:#e05a45}
.stat .tile{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;font-size:20px;background:var(--green-soft);color:var(--green2);flex-shrink:0}
.stat.o .tile{background:var(--orange-soft);color:var(--orange-d)}
.stat.r .tile{background:#fdece9;color:#c23c25}
.stat b{display:block;font-size:25px;line-height:1.3;font-weight:800;color:var(--green)}
.stat span{font-size:12.5px;color:var(--mut);font-weight:600}
.stat .sub{font-size:11.5px;color:var(--mut);margin-top:2px}

.jump{display:flex;align-items:center;gap:12px;background:#fff;border:1px solid var(--line);border-radius:15px;padding:13px 15px;box-shadow:0 6px 18px rgba(34,57,47,.05);transition:.18s}
.jump:hover{transform:translateY(-2px);border-color:#cddbd1;box-shadow:var(--shadow)}
.jump .tile{width:40px;height:40px;border-radius:11px;background:var(--orange-soft);color:var(--orange-d);display:grid;place-items:center;font-size:17px;flex-shrink:0}
.jump b{display:block;font-size:13.5px;color:var(--green)}
.jump small{display:block;font-size:11.5px;color:var(--mut);line-height:1.5}
.jump .arr{margin-inline-start:auto;color:var(--mut);font-size:15px}

/* tables */
.table-wrap{background:#fff;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow)}
table.tbl{width:100%;border-collapse:collapse}
table.tbl th,table.tbl td{text-align:right;padding:12px 16px;border-bottom:1px solid #edf1ee;font-size:13.3px;vertical-align:middle}
table.tbl th{background:#f7f9f7;font-weight:700;color:#3d4b44;font-size:12.4px;white-space:nowrap}
table.tbl tr:last-child td{border-bottom:0}
table.tbl tbody tr{transition:.15s}
table.tbl tbody tr:hover{background:#fafcfa}
.tbl .thumb{width:52px;height:40px;border-radius:9px;object-fit:cover;background:var(--green-soft);flex-shrink:0}
.tbl .ic-tile{width:38px;height:38px;border-radius:10px;background:var(--green-soft);color:var(--green2);display:grid;place-items:center;font-weight:800;font-size:16px;flex-shrink:0}
.tbl .ttl{display:flex;align-items:center;gap:11px;font-weight:700;color:var(--green)}
.tbl .ttl small{display:block;font-weight:500;color:var(--mut);font-size:11.5px}
.pager{display:flex;gap:8px;justify-content:center;align-items:center;margin-top:18px;font-size:12.5px;color:var(--mut)}
.pager a,.pager span.pg{display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 11px;border:1px solid var(--line);border-radius:9px;background:#fff;font-weight:700;color:var(--green2)}
.pager a:hover{border-color:var(--orange);color:var(--orange-d)}
.pager span.cur{background:var(--green);border-color:var(--green);color:#fff}
.pager span.dis{opacity:.45}

/* forms */
.form-card{max-width:920px}
.form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 16px}
.form-grid .full{grid-column:1/-1}
.img-pick{display:grid;grid-template-columns:repeat(auto-fill,minmax(118px,1fr));gap:10px;margin-top:4px}
.img-pick label{position:relative;margin:0;border:2px solid var(--line);border-radius:12px;overflow:hidden;cursor:pointer;background:#fff;transition:.15s;display:block}
.img-pick label:hover{border-color:#c9d8ce}
.img-pick input{position:absolute;opacity:0;pointer-events:none}
.img-pick img{width:100%;height:74px;object-fit:cover}
.img-pick span{display:block;font-size:10px;color:var(--mut);padding:4px 6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;direction:ltr;text-align:center}
.img-pick label:has(input:checked){border-color:var(--orange);box-shadow:0 0 0 3px rgba(242,122,18,.15)}
.img-pick label:has(input:checked) span{color:var(--orange-d);font-weight:700}

/* settings */
.set-head{display:flex;align-items:center;gap:10px;margin-bottom:16px}
.set-head .tile{width:38px;height:38px;border-radius:11px;background:var(--orange-soft);color:var(--orange-d);display:grid;place-items:center;font-size:16px}
.set-head b{font-size:15.5px;color:var(--green)}
.set-save{position:sticky;bottom:14px;z-index:5;display:flex;gap:10px;align-items:center;margin-top:6px;background:rgba(255,255,255,.94);backdrop-filter:blur(6px);border:1px solid var(--line);border-radius:14px;padding:10px 14px;box-shadow:var(--shadow)}
.set-save .muted{margin-inline-start:auto}

/* messages */
.msg-hero{display:flex;align-items:center;gap:14px;margin-bottom:18px}
.msg-hero .ava{width:54px;height:54px;border-radius:16px;background:linear-gradient(135deg,var(--orange),var(--orange-d));color:#fff;display:grid;place-items:center;font-weight:800;font-size:20px}
.msg-hero h2{margin:0;font-size:19px;font-weight:800;color:var(--green)}
.msg-hero small{color:var(--mut);font-size:12.5px}
.info-row{display:flex;gap:10px;flex-wrap:wrap;margin:14px 0}
.info-chip{background:#f7f9f7;border:1px solid var(--line);border-radius:12px;padding:9px 14px;font-size:13px;display:flex;gap:8px;align-items:center}
.info-chip b{color:var(--green)}
.info-chip a{color:var(--orange-d);font-weight:700;direction:ltr}

/* login */
.login-page{min-height:100vh;display:grid;place-items:center;padding:24px;background:radial-gradient(1000px 520px at 85% -10%,#fde7d2 0%,transparent 60%),radial-gradient(900px 600px at 0% 110%,#dbe7de 0%,transparent 55%),var(--bg)}
.login-card{width:min(940px,100%);background:#fff;border-radius:26px;overflow:hidden;box-shadow:0 30px 70px rgba(34,57,47,.18);display:grid;grid-template-columns:1.05fr 1fr}
.login-side{background:linear-gradient(160deg,var(--green2) 0%,var(--green) 50%,var(--green3) 100%);color:#fff;padding:40px 36px;position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;gap:28px}
.login-side::before{content:"";position:absolute;width:280px;height:280px;border-radius:50%;background:rgba(242,122,18,.28);filter:blur(10px);bottom:-130px;left:-90px}
.login-side::after{content:"";position:absolute;width:220px;height:220px;border-radius:50%;border:1px solid rgba(255,255,255,.16);top:-70px;right:-70px}
.login-side .brand{padding:0;border:0;margin:0;position:relative;z-index:1}
.login-side .mark{width:52px;height:52px;border-radius:15px;background:rgba(255,255,255,.13)}
.login-side h2{font-size:25px;line-height:1.7;font-weight:800;margin:0 0 10px;position:relative;z-index:1}
.login-side h2 em{font-style:normal;color:var(--orange)}
.login-side p{color:#c9d9cf;font-size:13px;line-height:2.1;margin:0;position:relative;z-index:1}
.login-side ul{list-style:none;padding:0;margin:18px 0 0;display:flex;flex-direction:column;gap:9px;position:relative;z-index:1}
.login-side li{display:flex;align-items:center;gap:9px;font-size:12.8px;color:#e4eee8}
.login-side li i{width:26px;height:26px;border-radius:8px;background:rgba(255,255,255,.12);display:grid;place-items:center;font-style:normal;color:var(--orange);font-size:12px}
.login-form{padding:40px 36px;display:flex;flex-direction:column;justify-content:center}
.login-form h1{font-size:21px;font-weight:800;color:var(--green);margin:0 0 4px}
.login-form .lead{color:var(--mut);font-size:13px;margin:0 0 22px}
.login-form .field{margin-bottom:14px}
.login-form .btn{width:100%;min-height:46px;font-size:14.5px;margin-top:4px}
.login-back{display:block;text-align:center;font-size:12.5px;color:var(--mut);margin-top:16px}
.login-back:hover{color:var(--orange-d)}
.login-msg{background:#fdf0ef;border:1px solid #f0cdca;color:#a0231c;padding:10px 13px;border-radius:11px;font-size:13px;font-weight:600;margin-bottom:16px}

/* responsive */
@media(max-width:1080px){
  .cols-4{grid-template-columns:repeat(2,minmax(0,1fr))}
  .split{grid-template-columns:1fr}
}
@media(max-width:900px){
  .shell{flex-direction:column}
  .side{width:100%;height:auto;position:static;flex-direction:row;flex-wrap:wrap;align-items:center;gap:8px;padding:12px 14px}
  .side .brand{border:0;padding:0 6px 0 0;margin:0}
  .side .brand small{display:none}
  .side .lbl{display:none}
  .side .snav{flex-direction:row;flex-wrap:wrap;gap:5px;flex:1}
  .snav a,.snav button{padding:7px 10px;font-size:12.5px;width:auto}
  .snav a .ic,.snav button .ic{display:none}
  .side-foot{margin:0;padding:0;border:0;flex-direction:row}
  .side-foot a,.side-foot button{padding:7px 11px;font-size:12px}
  .topbar{padding:12px 16px}
  .content{padding:18px 16px 50px}
  .login-card{grid-template-columns:1fr}
  .login-side{padding:26px 24px}
  .login-side ul{display:none}
  .login-form{padding:26px 24px 30px}
}
@media(max-width:680px){
  .cols-2,.cols-3,.cols-4,.form-grid{grid-template-columns:1fr}
  .table-wrap{overflow-x:auto}
  table.tbl{min-width:620px}
  .hello h2{font-size:18px}
  .topbar .who{display:none}
}
</style>
@yield('head')
</head>
<body>
@auth
@php
  $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count();
  $resCounts = [];
  foreach (config('admin.resources') as $k => $r) { $resCounts[$k] = $r['model']::count(); }
@endphp
<div class="shell">
 <aside class="side">
  <a class="brand" href="{{ route('admin.dashboard') }}">
   <span class="mark"><svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M5 21V11a7 7 0 0 1 14 0v10" stroke="#f27a12" stroke-width="2.4" stroke-linecap="round"/><path d="M9.5 21v-6.5a2.5 2.5 0 0 1 5 0V21" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/></svg></span>
   <span><b>{{ setting('brand_prefix', 'استودیو') }} <span>{{ setting('brand_main', 'رواق') }}</span></b><small>ARCHITECTURE · INTERIOR</small></span>
  </a>

  <div class="lbl">مدیریت سایت</div>
  <nav class="snav">
   <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}"><span class="ic">⌂</span> داشبورد</a>
   <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'on' : '' }}"><span class="ic">✉</span> درخواست‌های مشاوره @if ($unreadCount > 0)<span class="cnt new">{{ fa_number($unreadCount) }}</span>@endif</a>
  </nav>

  <div class="lbl">مدیریت محتوا</div>
  <nav class="snav">
   @foreach (config('admin.resources') as $key => $res)
    <a href="{{ route('admin.resources.index', $key) }}" class="{{ request()->is('admin/content/'.$key.'*') ? 'on' : '' }}"><span class="ic">{{ $res['icon'] ?? '•' }}</span> {{ $res['label'] }} <span class="cnt">{{ fa_number($resCounts[$key] ?? 0) }}</span></a>
   @endforeach
  </nav>

  <div class="lbl">تنظیمات</div>
  <nav class="snav">
   <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'on' : '' }}"><span class="ic">⚙</span> تنظیمات سایت</a>
  </nav>

  <div class="side-foot">
   <a href="{{ route('home') }}" target="_blank"><span>↗</span> مشاهده سایت</a>
   <form method="POST" action="{{ route('admin.logout') }}" style="margin:0">@csrf
    <button class="logout" type="submit" style="width:100%">⏻ خروج از حساب</button>
   </form>
  </div>
 </aside>

 <div class="main">
  <header class="topbar">
   <div>
    <div class="crumb">پنل مدیریت <span>/</span> <b>@yield('title', 'داشبورد')</b></div>
    <h1>@yield('title', 'داشبورد')</h1>
   </div>
   <div class="who">
    <div style="text-align:left">
     <b>{{ auth()->user()->name ?? 'مدیر سایت' }}</b>
     <small>{{ auth()->user()->email ?? '' }}</small>
    </div>
    <span class="ava">{{ setting('logo_letter', 'ر') }}</span>
   </div>
  </header>

  <main class="content">
   @if (session('status'))
    <div class="status"><span>✓</span> {{ session('status') }}</div>
   @endif
   @if ($errors->any())
    <div class="errors"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
   @endif

   @yield('content')
  </main>
 </div>
</div>
@else
@yield('content')
@endauth
</body>
</html>
