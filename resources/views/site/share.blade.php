@extends('layouts.site')
@section('title', 'Share your experience')
@section('head')<meta name="robots" content="noindex">@endsection
@section('content')
<section class="page lined"><div class="wrap"><h1>How has it been at {{ $school->name }}?</h1><p class="lead">Tell other schools what changed since you started using the portal and apps.</p></div></section>
<div class="band"><div class="wrap" style="max-width:760px">
@if (session('sent'))
<div class="done" role="status"><h2>Thank you</h2><p>We will read it before it appears on the website.</p></div>
@else
<form class="form" method="post" action="{{ route('share.send', $school->share_token) }}" enctype="multipart/form-data">@csrf
<div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
@include('partials.field', ['name' => 'person', 'label' => 'Your name', 'required' => true, 'half' => true, 'auto' => 'name'])
@include('partials.field', ['name' => 'role', 'label' => 'Your role at the school', 'required' => true, 'half' => true])
@include('partials.field', ['name' => 'quote', 'label' => 'Your experience', 'type' => 'textarea', 'required' => true])
<label class="h" for="f-rating">Rating <small>(optional)</small><select id="f-rating" name="rating"><option value="">Choose</option>@foreach ([5 => 'Excellent', 4 => 'Good', 3 => 'Fair', 2 => 'Poor', 1 => 'Bad'] as $n => $l)<option value="{{ $n }}" @selected(old('rating') == $n)>{{ $n }}: {{ $l }}</option>@endforeach</select></label>
@include('partials.field', ['name' => 'photo', 'label' => 'Your photo', 'type' => 'file', 'half' => true])
<div><label class="check"><input type="checkbox" name="consent" value="1" required>Vite Schools may show my name, role, photo and words on its website.</label>@error('consent')<span class="err">{{ $message }}</span>@enderror</div>
<div><button class="btn">Send</button></div>
</form>
@endif
</div></div>
@endsection
