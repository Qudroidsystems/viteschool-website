@extends('layouts.site')
@section('title', 'Too many tries')
@section('content')
<section class="page"><div class="wrap"><h1>Too many tries</h1><p class="lead">Wait a few minutes and try again.</p><div class="btns"><a class="btn white" href="{{ route('home') }}">Go to the home page</a></div></div></section>
@endsection
