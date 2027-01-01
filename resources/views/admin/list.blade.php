@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', $type['many'])
@section('content')
<div class="top"><div><h1>{{ $type['many'] }}</h1><p>{{ $type['intro'] }}</p></div><a class="btn" href="{{ route('admin.create', $type['key']) }}">{{ Icons::svg('plus', 19) }}Add {{ $type['one'] }}</a></div>
@if ($type['key'] === 'schools' && \App\Support\ConsoleSchools::on())
@php($seen = \App\Models\Setting::read('console_seen'))
<form class="box" method="post" action="{{ route('admin.schools.refresh') }}" style="display:flex;flex-wrap:wrap;gap:12px 24px;align-items:center;justify-content:space-between;margin-bottom:18px">@csrf<p style="margin:0">The website shows the schools registered in the Viteschool console. Register a school there to add it, and change names and contact details there. {{ $seen ? 'Last brought in '.\Illuminate\Support\Carbon::parse($seen)->diffForHumans().'.' : 'Nothing has been brought in yet.' }}@if (\App\Models\Setting::read('console_problem')) <b>The last try did not work, so the website is showing its own copy.</b>@endif</p><button class="btn line">Bring in schools now</button></form>
@endif
<form class="bar" method="get"><input type="search" name="q" value="{{ request('q') }}" aria-label="Search" placeholder="Search">
@if (request('show'))<input type="hidden" name="show" value="{{ request('show') }}">@endif
<button class="btn line">Search</button><div class="chips">@foreach (['' => 'All', 'live' => $type['key'] === 'users' ? 'Active' : 'Shown', 'hidden' => $type['key'] === 'users' ? 'Off' : 'Hidden'] as $k => $l)<a href="{{ route('admin.list', array_filter([$type['key'], 'show' => $k, 'q' => request('q')])) }}" @if ((string) request('show') === $k) aria-current="true" @endif>{{ $l }}</a>@endforeach</div></form>
<div class="tw">@if ($rows->isEmpty())<div class="empty">{{ request('q') || request('show') ? 'Nothing matches.' : 'Nothing here yet. Add the first '.$type['one'].'.' }}</div>@else
<table class="rows"><thead><tr><th>{{ $type['key'] === 'products' ? 'App' : ucfirst($type['one']) }}</th>@foreach ($type['columns'] as $l)<th>{{ $l }}</th>@endforeach<th>Status</th><th></th></tr></thead>
@foreach ($rows as $r)
<tr><td><a class="t" href="{{ route('admin.edit', [$type['key'], $r->id]) }}">{{ data_get($r, $type['title']) }}</a>@if ($r instanceof \App\Models\School && \App\Support\ConsoleSchools::on() && ($r->console_id || ! $r->console_listed))<br><small>{{ $r->console_listed ? 'Console' : 'Not on the console\'s list, so hidden' }}</small>@endif</td>
@foreach ($type['columns'] as $c => $l)
@php($v = data_get($r, $c))
<td class="x">@if ($c === 'image')<img class="thumb" src="{{ \App\Support\Text::upload($v) }}" alt="">@elseif ($v instanceof \DateTimeInterface){{ $v->format('j M Y') }}@elseif ($c === 'status'){{ \App\Models\Product::STATUSES[$v] ?? $v }}@elseif ($c === 'platform'){{ $r->platformName() }}@elseif (filled($v))<span class="clip">{{ $v }}</span>@endif</td>
@endforeach
@php($on = $r->{$type['switch']})
<td><form method="post" action="{{ route('admin.toggle', [$type['key'], $r->id]) }}">@csrf @method('PATCH')<button class="pill {{ $on ? 'on' : '' }}" title="{{ $on ? 'Press to turn off' : 'Press to turn on' }}">{{ $type['key'] === 'users' ? ($on ? 'Active' : 'Off') : ($on ? 'Shown' : 'Hidden') }}</button></form></td>
<td class="acts">@if ($on && isset($type['public']))<a class="ib" href="{{ $type['public']($r) }}" target="_blank" rel="noopener" aria-label="View on the website">{{ Icons::svg('external-link', 19) }}</a>@endif
<a class="ib" href="{{ route('admin.edit', [$type['key'], $r->id]) }}" aria-label="Edit">{{ Icons::svg('pencil', 19) }}</a>
<form method="post" action="{{ route('admin.delete', [$type['key'], $r->id]) }}">@csrf @method('DELETE')<button class="ib" data-cls="ib" data-sure="Delete?" aria-label="Delete">{{ Icons::svg('trash-2', 19) }}</button></form></td></tr>
@endforeach</table>@endif</div>
{{ $rows->links() }}
@endsection
