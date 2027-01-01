@extends('layouts.site')
@section('title', $page->title)
@section('content')
<section class="page lined"><div class="wrap"><h1>{{ $page->title }}</h1></div></section>
<div class="band"><div class="wrap"><div class="prose">{{ \App\Support\Text::markdown($page->body) }}</div></div></div>
@includeWhen($page->slug === 'about', 'partials.about')
@endsection
