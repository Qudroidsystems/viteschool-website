{{-- The rest of the About page. Each part stays hidden until it is filled in. --}}
@use('App\Support\Icons')
@use('App\Support\Text')
@use('App\Models\Setting')
@if ($story = Setting::read('company_story'))
<section class="band pale"><div class="wrap split"><div><h2>Our story</h2></div><div class="prose">{{ Text::markdown($story) }}</div></div></section>
@endif
@if ($team->isNotEmpty())
<section class="band"><div class="wrap"><h2>The people</h2><ul class="team">@foreach ($team as $t)<li>@if ($t->photo)<img src="{{ Text::upload($t->photo) }}" alt="" loading="lazy">@else<span aria-hidden="true">{{ \Illuminate\Support\Str::of($t->name)->explode(' ')->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('') }}</span>@endif<div><h3>{{ $t->name }}</h3>@if ($t->role)<b>{{ $t->role }}</b>@endif @if ($t->bio)<p>{{ $t->bio }}</p>@endif</div></li>@endforeach</ul></div></section>
@endif
@php($address = Setting::read('address'))
@php($hours = Setting::read('hours'))
@if ($address || $hours)
<section class="band" @if ($team->isNotEmpty()) style="padding-top:0" @endif><div class="wrap split"><div><h2>Where to find us</h2></div>
<dl class="facts">@if ($address)<div><dt>Office</dt><dd>{{ $address }}</dd></div>@endif @if ($hours)<div><dt>Open</dt><dd>{{ $hours }}</dd></div>@endif</dl></div></section>
@endif
@include('partials.call')
