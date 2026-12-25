@extends('layouts.site')
@section('title', 'You cannot open this page')
@section('content')
<section class="page"><div class="wrap"><h1>You cannot open this page</h1><p class="lead">Ask an owner of the website for access.</p><div class="btns"><a class="btn white" href="{{ route('home') }}">Go to the home page</a></div></div></section>
@endsection
