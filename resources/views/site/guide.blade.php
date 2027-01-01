@extends('layouts.site')
@section('title', $guide->title)
@section('description', $guide->summary ?? '')
@section('content')
<section class="page lined"><div class="wrap"><p class="over"><a href="{{ route('help') }}">Help</a></p><h1>{{ $guide->title }}</h1><p class="lead">{{ $guide->summary }}</p></div></section>
<div class="band"><div class="wrap guide"><article class="prose">{{ \App\Support\Text::markdown($guide->body) }}</article>
<aside>@if ($guide->audiences)<p class="tags">For {{ \Illuminate\Support\Str::lower(collect($guide->audiences)->map(fn ($a) => \App\Models\Feature::AUDIENCES[$a] ?? $a)->join(', ', ' and ')) }}</p>@endif
@if ($others->isNotEmpty())<h2>More guides</h2><ul>@foreach ($others as $g)<li><a href="{{ route('guide', $g->slug) }}">{{ $g->title }}</a></li>@endforeach</ul>@endif
<p>Did this not help? <a href="{{ route('contact') }}">Tell us</a>.</p></aside></div></div>
@endsection
