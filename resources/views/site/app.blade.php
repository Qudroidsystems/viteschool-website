@extends('layouts.site')
@use('App\Support\Icons')
@use('App\Support\Text')
@section('title', $product->name)
@section('description', $product->summary ?? '')
@section('content')
<section class="page lined"><div class="wrap"><div class="titleline">@if ($product->icon)<img src="{{ Text::upload($product->icon) }}" alt="">@endif<div><h1>{{ $product->name }}</h1>@include('partials.stage')</div></div><p class="lead">{{ $product->tagline }}</p></div></section>
<div class="band" style="padding-top:0"><div class="wrap">
<section class="appx" style="align-items:start"><div class="art">@include('partials.art')</div>
<div><p style="font-size:19px">{{ $product->summary }}</p>
<ul class="ticks">@foreach ($product->lines('highlights') as $l)<li>{{ Icons::svg('check', 22) }}{{ $l }}</li>@endforeach</ul>
@if ($product->audience)<p style="margin-top:20px;color:var(--soft)">For {{ \Illuminate\Support\Str::lcfirst($product->audience) }}</p>@endif
@include('partials.gets')</div></section>
@if ($product->screenshots->count() > 1)<section><h2 class="top2">Screens</h2><div class="shots" tabindex="0" aria-label="Screenshots">@foreach ($product->screenshots as $s)<figure><img src="{{ Text::upload($s->image) }}" alt="{{ $s->caption ?: $product->name.' screenshot' }}" loading="lazy">@if ($s->caption)<figcaption>{{ $s->caption }}</figcaption>@endif</figure>@endforeach</div></section>@endif
@if ($product->body)<div class="prose top2">{{ Text::markdown($product->body) }}</div>@endif
@if ($notes = $product->downloads->filter->notes->first())<div class="prose top2"><h2>New in version {{ $notes->version }}</h2><p>{!! nl2br(e($notes->notes)) !!}</p></div>@endif
@if ($schools->isNotEmpty())<section class="top2"><h2>Schools this app is for</h2><ul class="sch">@foreach ($schools as $s)<li>@include('partials.badge', ['school' => $s])<div><h3><a href="{{ route('school', $s->slug) }}">{{ $s->name }}</a></h3><small>{{ $s->location }}</small></div></li>@endforeach</ul></section>@endif
</div></div>
@include('partials.call')
@endsection
