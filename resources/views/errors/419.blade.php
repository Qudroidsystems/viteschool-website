@extends('layouts.site')
@section('title', 'This page was open too long')
@section('content')
<section class="page"><div class="wrap"><h1>This page was open too long</h1><p class="lead">Go back, refresh it and send the form again.</p><div class="btns"><a class="btn white" href="{{ route('home') }}">Go to the home page</a></div></div></section>
@endsection
