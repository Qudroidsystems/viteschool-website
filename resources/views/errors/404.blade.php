@extends('layouts.site')
@section('title', 'This page is not here')
@section('content')
<section class="page"><div class="wrap"><h1>This page is not here</h1><p class="lead">It may have moved. Try the menu above.</p><div class="btns"><a class="btn white" href="{{ route('home') }}">Go to the home page</a></div></div></section>
@endsection
