@extends('layouts.admin')
@use('App\Models\Lead')
@section('title', 'Enquiries')
@section('content')
<div class="top"><div><h1>Enquiries</h1><p>Demo requests and messages sent from the website.</p></div><a class="btn line" href="{{ route('admin.leads.export', request()->only('q', 'status')) }}">{{ \App\Support\Icons::svg('download', 19) }}Download as Excel (CSV)</a></div>
<form class="bar" method="get"><input type="search" name="q" value="{{ request('q') }}" aria-label="Search" placeholder="Name, school or phone">@if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif<button class="btn line">Search</button></form>
<div class="chips" style="margin-bottom:16px"><a href="{{ route('admin.leads') }}" @unless (request('status')) aria-current="true" @endunless>All {{ $totals->sum() }}</a>@foreach (Lead::STATUSES as $k => $l)<a href="{{ route('admin.leads', ['status' => $k]) }}" @if (request('status') === $k) aria-current="true" @endif>{{ $l }} {{ $totals[$k] ?? 0 }}</a>@endforeach</div>
<div class="tw">@if ($leads->isEmpty())<div class="empty">{{ request('q') || request('status') ? 'Nothing matches.' : 'No enquiries yet.' }}</div>@else<table class="rows"><thead><tr><th>Name</th><th>School</th><th>Phone</th><th>Date</th><th>Status</th></tr></thead>
@foreach ($leads as $l)<tr><td><a class="t" href="{{ route('admin.lead', $l) }}">{{ $l->name }}</a></td><td class="x">{{ $l->school }}</td><td class="x">{{ $l->phone }}</td><td class="x">{{ $l->created_at->format('j M Y, H:i') }}</td><td><span class="pill {{ $l->status === 'new' ? 'new' : ($l->status === 'won' ? 'on' : '') }}">{{ Lead::STATUSES[$l->status] }}</span></td></tr>@endforeach</table>@endif</div>
{{ $leads->links() }}
@endsection
