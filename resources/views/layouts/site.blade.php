@php
    $title = trim($__env->yieldContent('title'));
    $about = trim($__env->yieldContent('description')) ?: $site('meta_description');
    $links = array_filter(['features' => 'Features', 'apps' => 'Apps', 'schools' => 'Schools', 'pricing' => $hasPlans ? 'Pricing' : null, 'news' => $hasNews ? 'News' : null]);
    $wa = preg_replace('/\D/', '', (string) $site('whatsapp'));
@endphp
<!doctype html>
<html lang="en-NG">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>{!! $title ? $title.' | Vite Schools' : 'Vite Schools: school portal and apps' !!}</title>
<meta name="description" content="{!! $about !!}">
<link rel="canonical" href="{{ url()->current() }}">
<meta property="og:title" content="{!! $title ?: 'Vite Schools' !!}">
<meta property="og:description" content="{!! $about !!}">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('img/share.png') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#1e3a5f">
<script>document.documentElement.classList.add('js')</script>
<link rel="icon" href="{{ asset('favicon.png') }}">
<link rel="preload" href="{{ asset('fonts/gabarito-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
@yield('head')
</head>
<body>
<div class="progress" aria-hidden="true"></div>
<a class="skip" href="#main">Skip to content</a>
@if ($site('notice'))<div class="notice">{{ $site('notice') }}</div>@endif
<header class="head"><div class="wrap">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="" width="40" height="40">Vite Schools</a>
    <button class="burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nav"><i></i><i></i><i></i></button>
    <nav class="nav" id="nav" aria-label="Main">
        @foreach ($links as $r => $label)<a href="{{ route($r) }}" @if (request()->routeIs($r, rtrim($r, 's'))) aria-current="page" @endif>{{ $label }}</a>@endforeach
        <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
        <a class="btn" href="{{ route('contact') }}#ask">Ask for a demo</a>
    </nav>
</div></header>
<main id="main">@yield('content')</main>
<footer class="foot"><div class="wrap">
    <div class="cols">
        <div><a class="brand" href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="" width="40" height="40">Vite Schools</a><p style="margin-top:16px;max-width:32ch">A school portal with phone and computer apps, by Qudroid Systems.</p></div>
        <div><h2>Product</h2><ul>@foreach ($links as $r => $label)<li><a href="{{ route($r) }}">{{ $label }}</a></li>@endforeach</ul></div>
        <div><h2>Help</h2><ul><li><a href="{{ route('schools') }}">Find your school's portal</a></li><li><a href="{{ route('contact') }}">Contact us</a></li>@foreach ($footPages as $p)<li><a href="{{ route('page', $p->slug) }}">{{ $p->title }}</a></li>@endforeach</ul></div>
        <div><h2>Talk to us</h2><ul>
            @if ($site('phone'))<li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $site('phone')) }}">{{ $site('phone') }}</a></li>@endif
            @if ($wa)<li><a href="https://wa.me/{{ $wa }}">WhatsApp</a></li>@endif
            @if ($site('email'))<li><a href="mailto:{{ $site('email') }}">{{ $site('email') }}</a></li>@endif
            @if ($site('address'))<li>{{ $site('address') }}</li>@endif
            @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'] as $k => $n)@if ($site($k))<li><a href="{{ $site($k) }}" rel="noopener">{{ $n }}</a></li>@endif @endforeach
        </ul></div>
    </div>
    <div class="end"><span>© {{ date('Y') }} Vite Schools</span><a href="https://qudroids.com/" rel="noopener">Qudroid Systems</a></div>
</div></footer>
<a class="totop" href="#main" aria-label="Back to the top">{{ \App\Support\Icons::svg('chevron-down', 24) }}</a>
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" onerror="document.documentElement.classList.remove('js')"></script>
</body>
</html>
