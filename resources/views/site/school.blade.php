@extends('layouts.site')
@use('App\Support\Icons')
@use('App\Support\Text')
@section('title', $school->name)
@section('description', $school->name.' uses the Vite Schools portal and apps.')
@section('content')
<section class="page lined"><div class="wrap"><div class="titleline">@include('partials.badge')<h1>{{ $school->name }}</h1></div>@if ($school->location)<p class="lead">{{ $school->location }}</p>@endif
@if ($school->portal_url)<div class="btns"><a class="btn white" href="{{ $school->portal_url }}" rel="noopener">Open the school's portal {{ Icons::svg('arrow-up-right', 20) }}</a></div>@endif</div></section>
<div class="band"><div class="wrap split">
<dl class="facts" style="margin:0">
@if ($school->product)<div><dt>Phone app</dt><dd><a href="{{ route('app', $school->product->slug) }}">{{ $school->product->name }}</a></dd></div>@endif
@if ($school->desktopProduct)<div><dt>Computer app</dt><dd><a href="{{ route('app', $school->desktopProduct->slug) }}">{{ $school->desktopProduct->name }}</a>@include('partials.stage', ['product' => $school->desktopProduct])</dd></div>@endif
@if ($school->portal_url)<div><dt>Address to enter in the app</dt><dd>{{ parse_url($school->portal_url, PHP_URL_HOST) }}</dd></div>@endif
@if ($school->since)<div><dt>With us since</dt><dd>{{ $school->since }}</dd></div>@endif
@if ($school->uses)<div><dt>What they use</dt><dd>{{ $school->uses }}</dd></div>@endif
@if ($school->website_url)<div><dt>Website</dt><dd><a href="{{ $school->website_url }}" rel="noopener">{{ parse_url($school->website_url, PHP_URL_HOST) }}</a></dd></div>@endif
</dl>
<div>@if ($school->photo)<img src="{{ Text::upload($school->photo) }}" alt="{{ $school->name }}" style="margin-bottom:28px;width:100%">@endif
@if ($school->story)<div class="prose">{{ Text::markdown($school->story) }}</div>@else<h2>Signing in for the first time</h2><ol class="prose" style="padding-left:22px;margin-top:16px"><li>Open the portal, or install the phone app and enter the address shown here.</li><li>Sign in with the username the school gave you. Parents use the phone number the school has on record.</li><li>If you cannot sign in, ask the school's office for a new password.</li></ol>@endif</div>
</div></div>
@if ($testimonials->isNotEmpty())<section class="band ruled"><div class="wrap"><h2>In their words</h2><div class="quotes">@foreach ($testimonials as $t)@include('partials.quote', ['showSchool' => false])@endforeach</div></div></section>@endif
@include('partials.call')
@endsection
