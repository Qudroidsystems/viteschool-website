@extends('layouts.admin')
@section('title', 'Change password')
@section('content')
<div class="top"><h1>Change password</h1></div>
<form class="box form" style="max-width:480px" method="post" action="{{ route('admin.password') }}">@csrf
@foreach (['current_password' => 'Current password', 'password' => 'New password', 'password_confirmation' => 'New password again'] as $n => $l)<div class="fl"><label for="{{ $n }}">{{ $l }}</label><input id="{{ $n }}" name="{{ $n }}" type="password" required autocomplete="{{ $n === 'current_password' ? 'current-password' : 'new-password' }}">@error($n)<span class="err">{{ $message }}</span>@enderror</div>@endforeach
<div><button class="btn">Save</button></div></form>
@endsection
