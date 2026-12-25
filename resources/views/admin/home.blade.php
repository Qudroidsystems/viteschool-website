@extends('layouts.admin')
@section('title', 'Home')
@section('content')
<div class="top"><h1>Hello, {{ auth()->user()->name }}</h1></div>
<div class="nums">@foreach ($counts as [$label, $n, $url])<a href="{{ $url }}"><b>{{ number_format($n) }}</b>{{ $label }}</a>@endforeach</div>
<div class="two"><section class="box"><h2>Latest enquiries</h2>
@forelse ($leads as $l)@if ($loop->first)<ul class="todo">@endif<li><a href="{{ route('admin.lead', $l) }}"><span>{{ $l->name }}@if ($l->school), {{ $l->school }}@endif</span><span style="color:var(--soft)">{{ $l->created_at->diffForHumans() }}</span></a></li>@if ($loop->last)</ul>@endif
@empty<p class="help">Demo requests and messages from the website appear here.</p>@endforelse</section>
@if ($todo)<section class="box"><h2>Still to do</h2><ul class="todo">@foreach ($todo as [$t, $u])@if (auth()->user()->isOwner() || $u !== route('admin.settings'))<li><a href="{{ $u }}">{{ $t }}</a></li>@endif @endforeach</ul></section>@endif</div>
@endsection
