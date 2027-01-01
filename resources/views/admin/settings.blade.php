@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<div class="top"><h1>Settings</h1></div>
<form method="post" action="{{ route('admin.settings') }}" style="max-width:870px">@csrf
@foreach ($groups as $title => $fields)<section class="box"><h2 style="margin-bottom:16px">{{ $title }}</h2><div class="form">@foreach ($fields as $name => $f)@include('admin.field', ['value' => \App\Models\Setting::read($name), 'record' => null])@endforeach</div></section>@endforeach
<div class="end gap"><button class="btn">Save settings</button></div></form>
@php($joined = \App\Support\ConsoleKey::read() !== null)
<section class="box" style="max-width:870px;margin-top:26px"><h2 style="margin-bottom:10px">Manage this website from the console</h2>
@if (session('code'))
<p>Copy this code and paste it in the console. It is shown only once, and anyone who has it can change this website, so do not send it by message.</p>
<p><label for="code" style="font-weight:600">Connection code</label><br><textarea id="code" readonly rows="4" style="width:100%;font-family:monospace" autocomplete="off">{{ session('code') }}</textarea></p>
@else
<p>{{ $joined ? 'A connection code has been made. Making a new one ends the old one.' : 'Make a connection code here, then paste it in the console. After that the console can change the content, settings and enquiries on this website.' }}</p>
@endif
<div class="gap" style="display:flex;flex-wrap:wrap;gap:12px;margin-top:16px"><form method="post" action="{{ route('admin.console.connect') }}">@csrf<button class="btn line">{{ $joined ? 'Make a new code' : 'Make a connection code' }}</button></form>
@if ($joined)<form method="post" action="{{ route('admin.console.disconnect') }}">@csrf @method('DELETE')<button class="btn line" data-sure="Disconnect?">Disconnect the console</button></form>@endif</div></section>
@endsection
