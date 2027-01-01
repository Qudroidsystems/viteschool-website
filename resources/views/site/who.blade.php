@extends('layouts.site')
@use('App\Support\Icons')
@section('title', 'For '.\Illuminate\Support\Str::lcfirst($role['menu']))
@section('description', $role['lead'])
@section('content')
<section class="page lined"><div class="wrap duo"><div><p class="over">{{ Icons::svg($role['icon'], 22) }}For {{ \Illuminate\Support\Str::lcfirst($role['menu']) }}</p><h1>{{ $role['title'] }}</h1><p class="lead">{{ $role['lead'] }}</p><div class="btns"><a class="btn white" href="{{ $who === 'parents' || $who === 'students' ? route('schools') : route('contact').'#ask' }}">{{ $who === 'parents' || $who === 'students' ? 'Find your school\'s portal' : 'Ask for a demo' }}</a></div></div><div class="headart solo" aria-hidden="true">@include('partials.device', ['kind' => $role['drawing']])</div></div></section>
<section class="band"><div class="wrap"><h2>Where it helps</h2>
<ol class="moments">@foreach ($role['moments'] as [$when, $what])<li><h3>{{ $when }}</h3><p>{{ $what }}</p></li>@endforeach</ol></div></section>
@if ($features->isNotEmpty())
<section class="band pale"><div class="wrap"><h2>What you can use</h2><p class="lead">Each school switches on the parts it needs, so yours may not have all of these.</p>
<ul class="feats top2">@foreach ($features as $f)<li>{{ Icons::svg($f->icon, 28) }}<h3>{{ $f->title }}@if ($f->is_new) <span class="stg">New</span>@endif</h3><p>{{ $f->body }}</p></li>@endforeach</ul></div></section>
@endif
<section class="band"><div class="wrap split"><div><h2>Good questions to ask</h2><p class="lead">{{ $who === 'parents' || $who === 'students' ? 'Your school can answer these.' : 'Bring these to the demo, and we will answer them with your own classes on the screen.' }}</p></div>
<ul class="asks">@foreach ($role['ask'] as $q)<li>{{ Icons::svg('circle-help', 24) }}{{ $q }}</li>@endforeach</ul></div></section>
@if ($guides->isNotEmpty())
<section class="band" style="padding-top:0"><div class="wrap"><h2>How to do it</h2><ul class="guides">@foreach ($guides as $g)<li>@include('partials.guidecard')</li>@endforeach</ul></div></section>
@endif
<nav class="band also" aria-label="Other people it is for"><div class="wrap"><h2>Also for</h2><ul>@foreach ($others as $k => $o)<li><a href="{{ route('for', $k) }}">{{ Icons::svg($o['icon'], 24) }}{{ $o['menu'] }}</a></li>@endforeach</ul></div></nav>
@include('partials.call')
@endsection
