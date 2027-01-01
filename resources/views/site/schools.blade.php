@extends('layouts.site')
@section('title', 'Schools')
@section('description', 'Schools that use Vite Schools, their portals and what they say about it.')
@section('content')
<section class="page lined"><div class="wrap duo"><div><h1>Schools using Vite Schools</h1><p class="lead">Parents, students and staff can open their portal from here.</p>
<label class="find" for="find">Find your school<input id="find" type="search" autocomplete="off" placeholder="School name or town"></label></div>@include('partials.headart', ['art' => 'schools', 'flags' => $schools->take(5)->pad(5, null)->all()])</div></section>
<div class="band"><div class="wrap">
<ul class="scards" style="margin-top:0">@foreach ($schools as $s)<li data-school="{{ \Illuminate\Support\Str::lower($s->name.' '.$s->location.' '.$s->address.' '.$s->motto) }}">@include('partials.schoolcard')</li>@endforeach</ul>
<p id="none" hidden style="padding-top:26px">No school matches that. Check the spelling, or ask your school for its portal address.</p>
</div></div>
@if ($testimonials->isNotEmpty())
<section class="band ruled" id="testimonials"><div class="wrap"><h2>What schools say</h2><div class="quotes">@foreach ($testimonials as $t)@include('partials.quote')@endforeach</div></div></section>
@endif
@include('partials.call')
@endsection
