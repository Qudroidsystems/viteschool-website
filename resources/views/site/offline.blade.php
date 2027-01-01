@extends('layouts.site')
@use('App\Support\Icons')
@section('title', 'Offline CBT exams')
@section('description', 'Run computer-based exams over your school\'s own Wi-Fi with no internet, then upload the results.')
@section('content')
<section class="page lined"><div class="wrap duo"><div><p class="over">{{ Icons::svg('wifi-off', 22) }}Offline exams</p><h1>CBT exams that carry on when the internet stops</h1><p class="lead">One computer in the school holds the exam. The others reach it over your own Wi-Fi.</p><div class="btns"><a class="btn white" href="{{ route('contact') }}#ask">Ask for a demo</a></div></div><div class="headart solo" aria-hidden="true">@include('partials.device', ['kind' => 'exam'])</div></div></section>
<section class="band"><div class="wrap"><h2>How an exam day goes</h2>
<ol class="moments">
<li><h3>The day before</h3><p>With internet on, the exam computer downloads the questions and the list of students allowed to write. Nothing changes after that.</p></li>
<li><h3>Students sit down</h3><p>They sign in with their admission number and their portal password, or a PIN you printed for them.</p></li>
<li><h3>They write</h3><p>Questions fill the screen and come in a different order for each student. You watch who is writing and how far they have gone.</p></li>
<li><h3>You upload</h3><p>When the internet is back, the answers go to the portal and are marked there, like any online exam.</p></li>
</ol></div></section>
<section class="band pale"><div class="wrap"><h2>When something goes wrong</h2>
<dl class="pairs">
<div><dt>{{ Icons::svg('wifi-off', 26) }}The internet goes off</dt><dd>Nothing happens to the exam. It was not using the internet.</dd></div>
<div><dt>{{ Icons::svg('refresh-cw', 26) }}The Wi-Fi drops</dt><dd>Students keep writing. Their answers wait on their own computer and are sent when the Wi-Fi returns.</dd></div>
<div><dt>{{ Icons::svg('alarm-clock', 26) }}The power fails</dt><dd>Answers already given are saved in two places. Pause every clock, and resume when the power is back.</dd></div>
<div><dt>{{ Icons::svg('copy', 26) }}The results are uploaded twice</dt><dd>The portal recognises them and does not record them twice. If two attempts disagree, it asks you to choose.</dd></div>
</dl></div></section>
<section class="band"><div class="wrap split"><div><h2>What you need</h2><p class="lead">No special equipment beyond a working computer room.</p></div>
<ul class="ticks big"><li>{{ Icons::svg('check', 22) }}One Windows computer to hold the exam, with the Viteschool computer app</li><li>{{ Icons::svg('check', 22) }}A computer for each student writing</li><li>{{ Icons::svg('check', 22) }}Wi-Fi or a network that joins them together. It does not need internet</li><li>{{ Icons::svg('check', 22) }}Internet for a short time before the exam, and again afterwards</li></ul></div></section>
<section class="band ruled"><div class="wrap"><h2>Try it in your own room first</h2><p class="lead">The computer app is still being tested with schools, so do a practice exam before a real one. Read <a href="{{ route('help') }}">the step-by-step guide</a>, or <a href="{{ route('contact') }}#ask">ask us to set up a trial</a>.</p></div></section>
@include('partials.call')
@endsection
