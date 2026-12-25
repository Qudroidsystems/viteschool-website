@extends('layouts.site')
@section('title', 'News')
@section('content')
<section class="page lined"><div class="wrap"><h1>News</h1><p class="lead">What is new in the portal and the apps.</p></div></section>
<div class="band"><div class="wrap">@if ($posts->isEmpty())<p>No news yet.</p>@endif<div class="posts">@foreach ($posts as $post)@include('partials.post')@endforeach</div>{{ $posts->links() }}</div></div>
@endsection
