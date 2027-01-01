@extends('layouts.site')
@use('App\Support\Icons')
@use('App\Models\Feature')
@section('title', 'Help')
@section('description', 'Step-by-step guides for parents, students, teachers and school offices using Vite Schools.')
@section('content')
<section class="page lined"><div class="wrap"><h1>How can we help?</h1><p class="lead">Short guides to the jobs people ask about most.</p></div></section>
<section class="band"><div class="wrap">
@if ($guides->isNotEmpty())
<div class="sift helpsift" hidden><label for="hs">Search the guides<input id="hs" type="search" autocomplete="off" placeholder="For example, password or fees"></label><div class="tabs2" role="group" aria-label="Show guides for">@foreach (['' => 'Everyone'] + Feature::AUDIENCES as $k => $l)<button type="button" data-who="{{ $k }}" aria-pressed="{{ $k === '' ? 'true' : 'false' }}">{{ $l }}</button>@endforeach</div></div>
<p id="noguide" role="status" hidden style="padding-top:26px">No guide matches that. <a href="{{ route('contact') }}">Ask us</a>.</p>
<h2 class="sr">Guides</h2>
<ul class="guides" id="guides">@foreach ($guides as $g)<li data-f="{{ \Illuminate\Support\Str::lower($g->title.' '.$g->summary.' '.$g->body) }}" data-who="{{ implode(' ', $g->audiences ?? []) }}">@include('partials.guidecard')</li>@endforeach</ul>
@endif
</div></section>
@if ($faqs->isNotEmpty())<section class="band pale"><div class="wrap split"><div><h2>Common questions</h2></div>@include('partials.faqs')</div></section>@endif
<section class="band"><div class="wrap split"><div><h2>Still stuck?</h2></div><div class="prose"><p><b>Parents and students:</b> ask your school first. The school holds your login, your bill and your results, and we cannot change them for you. <a href="{{ route('schools') }}">Find your school's contact details</a>.</p><p><b>Schools:</b> <a href="{{ route('contact') }}">send us a message</a> with what you were doing and what the screen said. Never send a password.</p></div></div></section>
@endsection
