@extends('layouts.site')
@section('title', $post->title)
@section('description', $post->summary ?? '')
@section('content')
<section class="page lined"><div class="wrap"><h1 style="max-width:24ch">{{ $post->title }}</h1>@if ($post->published_on)<p class="lead">{{ $post->published_on->format('j F Y') }}</p>@endif</div></section>
<article class="band"><div class="wrap"><div class="prose">@if ($post->image)<img src="{{ \App\Support\Text::upload($post->image) }}" alt="">@endif{{ \App\Support\Text::markdown($post->body) }}</div></div></article>
@endsection
