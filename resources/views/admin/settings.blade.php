@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<div class="top"><h1>Settings</h1></div>
<form method="post" action="{{ route('admin.settings') }}" style="max-width:870px">@csrf
@foreach ($groups as $title => $fields)<section class="box"><h2 style="margin-bottom:16px">{{ $title }}</h2><div class="form">@foreach ($fields as $name => $f)@include('admin.field', ['value' => \App\Models\Setting::read($name), 'record' => null])@endforeach</div></section>@endforeach
<div class="end gap"><button class="btn">Save settings</button></div></form>
@endsection
