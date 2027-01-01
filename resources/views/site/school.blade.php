@extends('layouts.site')
@use('App\Support\Icons')
@use('App\Support\Text')
@section('title', $school->name)
@section('description', $school->name.' uses the Vite Schools portal and apps.')
@section('content')
<section class="page lined"><div class="wrap schoolhead"><div class="plate big">@if ($school->logo)<img src="{{ Text::upload($school->logo) }}" alt="{{ $school->name }} logo" style="view-transition-name:school-{{ $school->id }}">@else<span class="badge" aria-hidden="true" style="view-transition-name:school-{{ $school->id }}">{{ $school->initials() }}</span>@endif</div>
<div><h1>{{ $school->name }}</h1>@if ($school->motto)<p class="lead">{{ $school->motto }}</p>@endif
<div class="btns">@if ($school->portal_url)<a class="btn white" href="{{ $school->portal_url }}" rel="noopener">Open the school's portal {{ Icons::svg('arrow-up-right', 20) }}</a>@endif @if ($school->website_url)<a class="btn ghost" href="{{ $school->website_url }}" rel="noopener">School website</a>@endif</div></div></div></section>
<div class="band"><div class="wrap split">
<dl class="facts tiles" style="margin:0">
@if ($v = $school->address ?: $school->location)<div class="full">{{ Icons::svg('map-pin', 24) }}<dt>Where</dt><dd>{{ $v }}</dd></div>@endif
@if ($school->phone)<div>{{ Icons::svg('phone', 24) }}<dt>School office</dt><dd>@foreach ($school->phones() as $n)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $n) }}">{{ $n }}</a>@unless ($loop->last)<br>@endunless @endforeach</dd></div>@endif
@if ($school->email)<div>{{ Icons::svg('mail', 24) }}<dt>Email</dt><dd><a href="mailto:{{ $school->email }}">{{ $school->email }}</a></dd></div>@endif
@if ($school->website_url)<div>{{ Icons::svg('globe', 24) }}<dt>Website</dt><dd><a href="{{ $school->website_url }}" rel="noopener">{{ parse_url($school->website_url, PHP_URL_HOST) }}</a></dd></div>@endif
@if ($school->product)<div>{{ Icons::svg('smartphone', 24) }}<dt>Phone app</dt><dd><a href="{{ route('app', $school->product->slug) }}">{{ $school->product->name }}</a></dd></div>@endif
@if ($school->desktopProduct)<div>{{ Icons::svg('monitor', 24) }}<dt>Computer app</dt><dd><a href="{{ route('app', $school->desktopProduct->slug) }}">{{ $school->desktopProduct->name }}</a>@include('partials.stage', ['product' => $school->desktopProduct])</dd></div>@endif
@if ($school->portal_url)<div class="full">{{ Icons::svg('key-round', 24) }}<dt>Address to enter in the app</dt><dd><span id="host">{{ parse_url($school->portal_url, PHP_URL_HOST) }}</span><button class="copy" type="button" data-copy="host" hidden>{{ Icons::svg('copy', 17) }}<span role="status">Copy</span></button></dd></div>@endif
@if ($school->since)<div>{{ Icons::svg('calendar-days', 24) }}<dt>With us since</dt><dd>{{ $school->since }}</dd></div>@endif
@if ($school->uses)<div class="full">{{ Icons::svg('layers', 24) }}<dt>What they use</dt><dd>{{ $school->uses }}</dd></div>@endif
</dl>
<div>@if ($school->photo)<img src="{{ Text::upload($school->photo) }}" alt="{{ $school->name }}" style="margin-bottom:28px;width:100%">@endif
@if ($school->story)<div class="prose">{{ Text::markdown($school->story) }}</div>@else<h2>Signing in for the first time</h2><ol class="walk"><li>Open the portal, or install the phone app and enter the address shown here.</li><li>Sign in with the username the school gave you. Parents use the phone number the school has on record.</li><li>If you cannot sign in, ask the school's office for a new password.</li></ol>@endif</div>
</div></div>
@if ($testimonials->isNotEmpty())<section class="band ruled"><div class="wrap"><h2>In their words</h2><div class="quotes">@foreach ($testimonials as $t)@include('partials.quote', ['showSchool' => false])@endforeach</div></div></section>@endif
@if ($others->isNotEmpty())<section class="band pale"><div class="wrap"><h2>Other schools</h2><ul class="scards">@foreach ($others as $s)<li>@include('partials.schoolcard')</li>@endforeach</ul></div></section>@endif
@include('partials.call')
@endsection
