@extends('layouts.site')
@use('App\Models\Setting')
@use('App\Support\Icons')
@section('title', 'Contact')
@section('description', 'Ask for a demo of the Vite Schools portal and apps, or send us a message.')
@section('content')
<section class="page lined"><div class="wrap duo"><div><h1>Talk to us</h1><p class="lead">Ask for a demo or send a message. Parents and students: for login problems, please contact your school first.</p></div>@include('partials.headart', ['art' => 'contact'])</div></section>
<div class="band"><div class="wrap split" id="ask">
<dl class="facts tiles one" style="margin:0">
@if ($v = Setting::read('phone'))<div>{{ Icons::svg('phone', 24) }}<dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $v) }}">{{ $v }}</a></dd></div>@endif
@if ($v = preg_replace('/\D/', '', (string) Setting::read('whatsapp')))<div>{{ Icons::svg('messages-square', 24) }}<dt>WhatsApp</dt><dd><a href="https://wa.me/{{ $v }}">Start a chat</a></dd></div>@endif
@if ($v = Setting::read('email'))<div>{{ Icons::svg('mail', 24) }}<dt>Email</dt><dd><a href="mailto:{{ $v }}">{{ $v }}</a></dd></div>@endif
@if ($v = Setting::read('address'))<div>{{ Icons::svg('map-pin', 24) }}<dt>Address</dt><dd>{{ $v }}</dd></div>@endif
@if ($v = Setting::read('hours'))<div>{{ Icons::svg('clock', 24) }}<dt>Open</dt><dd>{{ $v }}</dd></div>@endif
</dl>
@if (session('sent'))
<div class="done" role="status"><h2>We have your message</h2><p>Someone will contact you on the number you gave.</p></div>
@else
<form class="form" method="post" action="{{ route('contact.send') }}#ask">@csrf
<div class="hp" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<div class="pick">@foreach (['demo' => 'I want a demo for my school', 'message' => 'I have a question'] as $k => $l)<label class="check"><input type="radio" name="kind" value="{{ $k }}" @checked(old('kind', 'demo') === $k)>{{ $l }}</label>@endforeach</div>
@include('partials.field', ['name' => 'name', 'label' => 'Your name', 'required' => true, 'half' => true, 'auto' => 'name'])
@include('partials.field', ['name' => 'phone', 'label' => 'Phone', 'type' => 'tel', 'required' => true, 'half' => true, 'auto' => 'tel'])
@include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'half' => true, 'auto' => 'email'])
@include('partials.field', ['name' => 'role', 'label' => 'Your role', 'half' => true])
<div class="form" data-demo>
<label for="f-school">School <input id="f-school" name="school" value="{{ old('school') }}" autocomplete="organization" @error('school') aria-invalid="true" @enderror>@error('school')<span class="err">{{ $message }}</span>@enderror</label>
@include('partials.field', ['name' => 'location', 'label' => 'Town and state', 'half' => true])
<label class="h" for="f-students">Number of students <small>(optional)</small><select id="f-students" name="students"><option value="">Choose</option>@foreach (['Under 200', '200 to 500', '500 to 1,000', 'Over 1,000'] as $o)<option @selected(old('students') === $o)>{{ $o }}</option>@endforeach</select></label>
</div>
<label for="f-message">Message<textarea id="f-message" name="message" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>@error('message')<span class="err">{{ $message }}</span>@enderror</label>
<div><button class="btn">Send</button></div>
</form>
@endif
</div></div>
@if ($faqs->isNotEmpty())<section class="band" style="padding-top:0"><div class="wrap split"><h2>Questions schools ask</h2>@include('partials.faqs')</div></section>@endif
@endsection
