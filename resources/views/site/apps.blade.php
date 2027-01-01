@extends('layouts.site')
@section('title', 'Apps')
@section('description', 'The Vite Schools portal, the phone apps for parents, students and staff, and the computer apps with Offline CBT.')
@section('content')
<section class="page lined"><div class="wrap duo"><div><h1>The portal and its apps</h1><p class="lead">Not sure which app your school uses? <a href="{{ route('schools') }}">Find your school</a> and we will show you.</p></div>@include('partials.headart', ['art' => 'apps'])</div></section>
<div class="band" style="padding-block:0"><div class="wrap">
@foreach ($products as $p)
<section class="appx"><div class="art">@include('partials.art', ['product' => $p])</div>
<div><div class="titleline">@if ($p->icon)<img src="{{ \App\Support\Text::upload($p->icon) }}" alt="" style="view-transition-name:app-{{ $p->id }}">@endif<div><h2><a href="{{ route('app', $p->slug) }}" style="color:inherit;text-decoration:none">{{ $p->name }}</a></h2>@include('partials.stage')</div></div>
<p class="lead">{{ $p->summary }}</p>
@include('partials.gets', ['product' => $p])
<a class="more" href="{{ route('app', $p->slug) }}">What it does</a></div></section>
@endforeach
</div></div>
@include('partials.call')
@endsection
