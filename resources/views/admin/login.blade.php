<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in | Vite Schools admin</title><link rel="icon" href="{{ asset('favicon.png') }}"><link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}"></head>
<body><main class="login"><div class="box"><a class="brand" href="{{ route('home') }}"><img src="{{ asset('img/logo.png') }}" alt="">Vite Schools</a>
<h1 style="font-size:26px">Admin sign in</h1>
<form class="form gap" method="post" action="{{ route('login') }}">@csrf
<div class="fl"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">@error('email')<span class="err" role="alert">{{ $message }}</span>@enderror</div>
<div class="fl"><label for="password">Password</label><input id="password" name="password" type="password" required autocomplete="current-password"></div>
<label class="check"><input type="checkbox" name="remember" value="1">Keep me signed in</label>
<button class="btn">Sign in</button></form></div></main></body></html>
