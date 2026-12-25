@extends('layouts.site')
@section('title', 'Pricing')
@section('content')
<section class="page lined"><div class="wrap"><h1>Pricing</h1><p class="lead">Ask for a demo first if you are not sure which one fits.</p></div></section>
<div class="band"><div class="wrap plans">
@foreach ($plans as $p)<section class="plan {{ $p->is_highlighted ? 'top' : '' }}">@if ($p->is_highlighted)<em>Most popular</em>@endif<h2>{{ $p->name }}</h2><p>{{ $p->summary }}</p><p class="price">{{ $p->price ?: 'Ask us' }}</p>@if ($p->price && $p->period)<p>{{ $p->period }}</p>@endif
<ul class="ticks">@foreach ($p->lines('includes') as $l)<li>{{ \App\Support\Icons::svg('check', 22) }}{{ $l }}</li>@endforeach</ul><a class="btn" href="{{ route('contact') }}#ask">Ask for a demo</a></section>@endforeach
</div></div>
@endsection
