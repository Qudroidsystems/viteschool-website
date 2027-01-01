@extends('layouts.admin')
@section('title', ($record->exists ? 'Edit ' : 'Add ').$type['one'])
@section('content')
<div class="top"><h1>{{ $record->exists ? 'Edit' : 'Add' }} {{ $type['one'] }}</h1></div>
@if ($record instanceof \App\Models\School && $record->exists)
<section class="box" style="max-width:870px"><h2>Ask for a testimonial</h2><p class="help">Send this private link to the school. What they write waits under Testimonials until you show it.</p>
<div class="bar" style="margin:10px 0 0"><input id="share" readonly value="{{ $record->shareUrl() }}" aria-label="Testimonial link" style="flex:1;margin:0"><button class="btn line" type="button" data-copy="share">Copy link</button></div></section>
@endif
@if ($record instanceof \App\Models\School && $record->console_id)
<div class="ok" style="max-width:870px">This school comes from the console. Its name, motto, town, address, phone, email, website and portal address are replaced by what the console says. The logo, photo, apps, story and everything else can be changed here. To take it off the website, switch off "Show on the website" instead of deleting it.</div>
@endif
@if ($record instanceof \App\Models\Testimonial && $record->from_school)
<div class="ok" style="max-width:870px">Sent by the school on {{ $record->consented_at?->format('j F Y') }}, with permission to show it.</div>
@endif
<form class="box form gap" style="max-width:870px" method="post" enctype="multipart/form-data" action="{{ $record->exists ? route('admin.update', [$type['key'], $record->id]) : route('admin.store', $type['key']) }}">@csrf @if ($record->exists)@method('PUT')@endif
@foreach ($type['fields'] as $name => $f)@include('admin.field', ['value' => $record->exists ? $record->$name : null])@endforeach
<div class="end"><button class="btn">Save</button><a class="btn line" href="{{ route('admin.list', $type['key']) }}">Cancel</a></div></form>
@endsection
