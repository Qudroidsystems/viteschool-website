@extends('layouts.admin')
@use('App\Models\Lead')
@section('title', $lead->name)
@section('content')
<div class="top"><h1>{{ $lead->name }}</h1><a class="btn line" href="{{ route('admin.leads') }}">All enquiries</a></div>
<div class="two"><section class="box"><h2 style="margin-bottom:16px">{{ $lead->kind === 'demo' ? 'Wants a demo' : 'Sent a message' }}</h2><dl>
<dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $lead->phone) }}">{{ $lead->phone }}</a></dd>
@if ($lead->email)<dt>Email</dt><dd><a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></dd>@endif
@foreach (['school' => 'School', 'role' => 'Role', 'location' => 'Town and state', 'students' => 'Students'] as $k => $l)@if ($lead->$k)<dt>{{ $l }}</dt><dd>{{ $lead->$k }}</dd>@endif @endforeach
<dt>Sent</dt><dd>{{ $lead->created_at->format('j F Y, H:i') }}</dd>@if ($lead->message)<dt>Message</dt><dd>{!! nl2br(e($lead->message)) !!}</dd>@endif</dl></section>
<section class="box"><form class="form" style="grid-template-columns:1fr" method="post" action="{{ route('admin.lead.update', $lead) }}">@csrf @method('PUT')
<div class="fl"><label for="status">Status</label><select id="status" name="status">@foreach (Lead::STATUSES as $k => $l)<option value="{{ $k }}" @selected(old('status', $lead->status) === $k)>{{ $l }}</option>@endforeach</select></div>
<div class="fl"><label for="notes">Private notes</label><textarea id="notes" name="notes">{{ old('notes', $lead->notes) }}</textarea></div><div><button class="btn">Save</button></div></form>
<form class="gap" method="post" action="{{ route('admin.lead.delete', $lead) }}">@csrf @method('DELETE')<button class="btn red" data-cls="btn red" data-sure="Press again to delete">Delete</button></form></section></div>
@endsection
