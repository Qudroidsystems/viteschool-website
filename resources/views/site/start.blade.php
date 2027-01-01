@extends('layouts.site')
@use('App\Support\Icons')
@section('title', 'Getting started')
@section('description', 'What happens between the first call and the first report card, and what your school needs to prepare.')
@section('content')
<section class="page lined"><div class="wrap"><p class="over">{{ Icons::svg('list-checks', 22) }}Getting started</p><h1>From the first call to the first report card</h1><p class="lead">Start with the classes and the parts you need most. Add the rest when people are comfortable.</p></div></section>
<section class="band"><div class="wrap"><h2>The steps</h2>
<ol class="moments">
<li><h3>See it</h3><p>Tell us about your school. We show you the portal with the kind of classes and grading you use, and you ask anything.</p></li>
<li><h3>Choose the edition and the parts</h3><p>How you record scores decides <a href="{{ route('editions') }}">which edition fits</a>. Then pick what to switch on first.</p></li>
<li><h3>Set up the school</h3><p>Your portal gets its own web address, name and logo. You add terms, classes, subjects, grading and bills.</p></li>
<li><h3>Bring in your records</h3><p>Fill in one spreadsheet for each class and upload it. The portal tells you which rows need fixing.</p></li>
<li><h3>Give out logins</h3><p>Print slips for staff, and send parents their details by message or on paper. Everyone chooses their own password at first sign-in.</p></li>
<li><h3>Use it for real</h3><p>Mark registers and enter the first CA scores. By the end of term the report cards come from work already done.</p></li>
</ol></div></section>
<section class="band pale"><div class="wrap"><h2>What to have ready</h2><p class="lead">Gathering these first saves the most time.</p>
<ul class="feats top2">
@foreach ([['school', 'About the school', 'Name, address, motto, a clear logo and the principal\'s signature for report cards.'], ['layers', 'Classes and subjects', 'Every class and arm, the subjects each one takes, and who teaches them.'], ['users', 'Students and parents', 'Names, admission numbers, dates of birth, and a working phone number for each parent.'], ['award', 'How you grade', 'How many tests, the marks for each, the grade boundaries, and how positions are worked out.'], ['receipt', 'School bills', 'What each class pays each term, with any discounts and scholarships.'], ['user-check', 'Who does what', 'Who enters scores, who checks them, who handles money and who approves.']] as [$i, $t, $b])<li>{{ Icons::svg($i, 28) }}<h3>{{ $t }}</h3><p>{{ $b }}</p></li>@endforeach
</ul></div></section>
<section class="band"><div class="wrap split"><div><h2>A sensible order</h2><p class="lead">You do not have to start with everything. Many of the parts depend on student records being right.</p></div>
<dl class="facts"><div><dt>First</dt><dd>Student records, classes, registers and logins</dd></div><div><dt>Next</dt><dd>Score sheets, comments and report cards</dd></div><div><dt>Then</dt><dd>School bills, payments and messages to parents</dd></div><div><dt>When you are ready</dt><dd>CBT, e-learning, payroll and accounts</dd></div></dl></div></section>
@include('partials.call')
@endsection
