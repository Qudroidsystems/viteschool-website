@extends('layouts.site')
@section('title', 'Features')
@section('description', 'What the Vite Schools portal and apps do: results, CBT, fees, payroll, attendance, e-learning and messages to parents.')
@section('content')
<section class="page lined"><div class="wrap duo"><div><h1>Everything the portal and apps do</h1><p class="lead">Turn on the parts your school needs and leave the rest off.</p></div>@include('partials.headart', ['art' => 'features'])</div></section>
<nav class="jump" aria-label="Feature sections"><div class="wrap">@foreach ($groups as $g)<a href="#{{ $g->slug }}">{{ $g->name }}</a>@endforeach</div></nav>
<div class="band" style="padding-block:34px 60px"><div class="wrap">
<div class="sift" hidden><label for="sift">Search features<input id="sift" type="search" autocomplete="off" placeholder="For example, report card or fees"></label><div class="tabs2" role="group" aria-label="Show features for">@foreach (['' => 'Everyone'] + \App\Models\Feature::AUDIENCES as $k => $l)<button type="button" data-who="{{ $k }}" aria-pressed="{{ $k === '' ? 'true' : 'false' }}">{{ $l }}</button>@endforeach</div></div>
<p id="nofeat" role="status" hidden style="padding-top:26px">No feature matches that. <a href="{{ route('contact') }}">Ask us about it</a>.</p>
@foreach ($groups as $g)
<section class="group" id="{{ $g->slug }}"><div><h2>{{ $g->name }}</h2><p>{{ $g->summary }}</p></div>
<ul class="feats">@foreach ($g->features as $f)<li data-f="{{ \Illuminate\Support\Str::lower($f->title.' '.$f->body.' '.$g->name) }}" data-who="{{ implode(' ', $f->audiences ?? []) }}">{{ \App\Support\Icons::svg($f->icon, 28) }}<h3>{{ $f->title }}@if ($f->is_new) <span class="stg">New</span>@endif</h3><p>{{ $f->body }}</p>@if ($f->audiences)<span class="tags">For {{ \Illuminate\Support\Str::lower(collect($f->audiences)->map(fn ($a) => \App\Models\Feature::AUDIENCES[$a] ?? $a)->join(', ', ' and ')) }}</span>@endif</li>@endforeach</ul></section>
@endforeach
</div></div>
@include('partials.call')
@endsection
