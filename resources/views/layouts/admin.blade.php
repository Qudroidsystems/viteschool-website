@use('App\Support\Icons')
@php
    $here = request()->route('key');
    $menu = [
        ['Home', route('admin.home'), 'house', request()->routeIs('admin.home'), 0],
        ['Enquiries', route('admin.leads'), 'inbox', request()->routeIs('admin.lead*'), $newLeads],
        null,
    ];
    foreach (\App\Admin\Registry::all() as $k => $t) {
        if ($k === 'users') { continue; }
        $menu[] = [$t['many'], route('admin.list', $k), $t['icon'], $here === $k, $k === 'testimonials' ? $waiting : 0];
    }
    $menu[] = null;
    if (auth()->user()->isOwner()) {
        $menu[] = ['Admins', route('admin.list', 'users'), 'users', $here === 'users', 0];
        $menu[] = ['Settings', route('admin.settings'), 'settings', request()->routeIs('admin.settings'), 0];
    }
    if ($console = \App\Models\Setting::read('console_url')) {
        $menu[] = ['Console', $console, 'monitor-cog', false, 0];
    }
    $menu[] = ['Change password', route('admin.password'), 'key-round', request()->routeIs('admin.password'), 0];
    $menu[] = ['View website', route('home'), 'external-link', false, 0];
@endphp
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>@yield('title') | Vite Schools admin</title>
<link rel="icon" href="{{ asset('favicon.png') }}"><link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}"></head>
<body><div class="app">
<aside class="side"><a class="brand" href="{{ route('admin.home') }}"><img src="{{ asset('img/logo.png') }}" alt="">Admin</a>
<button class="ib menu" type="button" aria-label="Menu" aria-expanded="false">{{ Icons::svg('menu', 26) }}</button>
<div class="inner"><ul>@foreach ($menu as $m)@if ($m)<li><a href="{{ $m[1] }}" @if ($m[3]) aria-current="page" @endif>{{ Icons::svg($m[2], 20) }}{{ $m[0] }}@if ($m[4])<span class="count">{{ $m[4] }}</span>@endif</a></li>@else<li><hr></li>@endif @endforeach</ul>
<form method="post" action="{{ route('admin.logout') }}">@csrf<button>{{ Icons::svg('log-out', 20) }}Sign out</button></form></div></aside>
<main class="main">
@if (session('ok'))<div class="ok" role="status">{{ session('ok') }}</div>@endif
@if (session('bad'))<div class="bad" role="alert">{{ session('bad') }}</div>@endif
@if ($errors->any())<div class="bad" role="alert">{{ $errors->count() === 1 ? $errors->first() : 'Some answers need fixing. See the notes in red below.' }}</div>@endif
@yield('content')
</main></div>
<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}"></script></body></html>
