@extends('layouts.site')
@use('App\Support\Icons')
@use('App\Models\Setting')
@section('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'Vite Schools', 'url' => route('home'), 'logo' => asset('img/logo.png'), 'telephone' => Setting::read('phone')], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endsection
@section('content')
<section class="hero lined"><div class="wrap">
    <div class="say">
        <h1>{{ Setting::read('hero_title', 'Run the whole school from one portal') }}</h1>
        <p class="lead">{{ Setting::read('hero_text') }}</p>
        @if ($audiences->isNotEmpty())<p class="madefor"><span aria-hidden="true">Made for <b data-words="{{ $audiences->pluck('label')->map(fn ($l) => \Illuminate\Support\Str::lower($l))->values()->toJson() }}">{{ \Illuminate\Support\Str::lower($audiences->first()['label']) }}</b></span><span class="sr">Made for {{ \Illuminate\Support\Str::lower($audiences->pluck('label')->join(', ', ' and ')) }}</span></p>@endif
        <div class="btns"><a class="btn white" href="{{ route('contact') }}#ask">Ask for a demo</a><a class="btn ghost" href="{{ route('apps') }}">See the apps</a></div>
    </div>
    <div class="stage">
        <div class="sheet" role="img" aria-label="Example report card for Adaeze Okafor: average 76.4 percent, third of 38 students">
            <div aria-hidden="true">
            <header>
                <svg class="crest" viewBox="0 0 48 54"><path d="M2 2h44v28c0 12-10 18-22 22C12 48 2 42 2 30z" fill="#1e3a5f"/><path d="M24 2h22v28c0 12-10 18-22 22z" fill="#142943"/><path d="M10 20c5-3 10-2 14 1 4-3 9-4 14-1v15c-5-3-10-2-14 1-4-3-9-4-14-1z" fill="#fff"/><path d="M24 21v15" stroke="#1e3a5f" stroke-width="1.5"/></svg>
                <div><b>Your School</b><span>Report card, first term 2026/2027</span></div>
            </header>
            <div class="who"><span>Name <b>Adaeze Okafor</b></span><span>Class <b>SS 2 Science</b></span><span class="eg">Example</span></div>
            <table>
                <tr><th>Subject</th><th>CA 1</th><th>CA 2</th><th>CA 3</th><th>Exam</th><th>Total</th><th>Grade</th></tr>
                @foreach ([['Mathematics', 84, 90, 87, 91, 89, 'A1'], ['English', 70, 74, 72, 68, 70, 'B2'], ['Biology', 78, 81, 75, 80, 79, 'A1'], ['Chemistry', 66, 72, 69, 61, 65, 'B3'], ['Civic Education', 88, 85, 91, 84, 86, 'A1'], ['Economics', 64, 70, 67, 73, 70, 'B2'], ['Yoruba', 76, 80, 78, 74, 76, 'A1']] as $r => $row)
                <tr>@foreach ($row as $n => $c)<td>@if ($n)<i style="--n:{{ $r * 6 + $n }}">{{ $c }}</i>@else{{ $c }}@endif</td>@endforeach</tr>
                @endforeach
            </table>
            <div class="sum"><span class="ring"><b>76.4%</b>Average<svg viewBox="0 0 104 66"><path pathLength="1" d="M70 6C40-2 4 10 3 34c-1 22 40 30 68 24 26-6 36-26 24-40C86 8 62 4 44 9"/></svg></span><span><b>3rd</b>of 38</span><span><b>57/60</b>Days present</span></div>
            <p class="rem">Class teacher: A steady, careful term. Give Chemistry more time.</p>
            </div>
        </div>
        @include('partials.device', ['kind' => 'parent', 'ping' => 'Report card is ready'])
        <div class="chips" aria-hidden="true">
            <div class="chip c1">{{ Icons::svg('wallet', 22) }}<span><b>₦85,000 received</b>School fees, first term</span></div>
            <div class="chip c2">{{ Icons::svg('wifi-off', 22) }}<span><b>Exam still running</b>38 of 40 answered, no internet</span></div>
        </div>
    </div>
</div></section>

@if ($ribbon->isNotEmpty())
<div class="ribbon" id="ribbon"><div class="run">@foreach ([false, true] as $copy)<ul @if ($copy) aria-hidden="true" @endif>@foreach ($ribbon as $f)<li>{{ Icons::svg($f->icon, 22) }}{{ $f->title }}</li>@endforeach</ul>@endforeach</div><button type="button" aria-pressed="false">Pause</button></div>
@endif

@if ($schools->isNotEmpty())
<section class="band"><div class="wrap">
    <h2>Schools using Vite Schools</h2>
    <p class="lead">Each school runs its own portal, under its own name and logo.</p>
    <ul class="scards">@foreach ($schools as $s)<li>@include('partials.schoolcard')</li>@endforeach</ul>
    <p style="margin-top:20px"><a class="more" href="{{ route('schools') }}">Find your school's portal {{ Icons::svg('arrow-up-right', 18) }}</a></p>
</div></section>
@endif

<section class="band figures lined"><div class="wrap"><h2 class="sr">Vite Schools in numbers</h2><dl>
    <div><dd data-up>{{ $featureCount }}</dd><dt>features, and you choose which to switch on</dt></div>
    <div><dd data-up>{{ $audiences->count() }}</dd><dt>kinds of user, each with their own view</dt></div>
    <div><dd data-up>{{ $products->count() }}</dd><dt>ways in: the portal, phone apps and computer apps</dt></div>
    <div><dd data-up="from">0</dd><dt>internet needed while a CBT exam is running</dt></div>
</dl></div></section>

@include('partials.story')

@if ($audiences->isNotEmpty())
<section class="band pale"><div class="wrap">
    <h2>What each person gets</h2>
    <p class="lead">Everyone signs in to the same system and sees only their own part of it.</p>
    <div class="tabs2" role="tablist" aria-label="Choose a role">
        @foreach ($audiences as $k => $a)<button type="button" role="tab" id="t-{{ $k }}" aria-controls="p-{{ $k }}">{{ $a['label'] }}</button>@endforeach
    </div>
    @foreach ($audiences as $k => $a)
    <div class="panel" role="tabpanel" id="p-{{ $k }}" aria-labelledby="t-{{ $k }}">
        <h3>{{ $a['label'] }}</h3>
        <ul class="feats">@foreach ($a['features']->unique('feature_group_id')->merge($a['features'])->unique('id')->take(6) as $f)<li>{{ Icons::svg($f->icon, 28) }}<h3>{{ $f->title }}</h3><p>{{ $f->body }}</p></li>@endforeach</ul>
        <div class="art">@include('partials.device', ['kind' => ['management' => 'portal', 'teachers' => 'teacher', 'bursars' => 'fees', 'parents' => 'parent', 'students' => 'exam'][$k] ?? 'portal'])</div>
    </div>
    @endforeach
    <div class="btns"><a class="btn line" href="{{ route('features') }}">See all {{ $featureCount }} features</a></div>
    <p class="rolelinks">Read more for @foreach (\App\Support\Roles::all() as $k => $r)<a href="{{ route('for', $k) }}">{{ \Illuminate\Support\Str::lcfirst($r['menu']) }}</a>{{ $loop->last ? '.' : ($loop->remaining === 1 ? ' and ' : ', ') }}@endforeach</p>
</div></section>
@endif

@if ($newFeatures->isNotEmpty())
<section class="band ruled"><div class="wrap">
    <h2>What is new</h2>
    <ul class="news2">@foreach ($newFeatures->take(6) as $f)<li>{{ Icons::svg($f->icon, 34) }}<h3>{{ $f->title }}</h3><p>{{ $f->body }}</p></li>@endforeach</ul>
</div></section>
@endif

@if ($products->isNotEmpty())
<section class="band navy"><div class="wrap">
    <h2>The portal and its apps</h2>
    <p class="lead">Set things up on the portal. Use it on a phone, in the office or in the computer room.</p>
    <div class="shelf">
    @foreach ($products as $p)
        <article class="tilt"><div class="art">@include('partials.art', ['product' => $p])</div>
        <h3>{{ $p->name }}</h3>@include('partials.stage')<p>{{ $p->tagline }}</p>
        <a class="more" href="{{ route('app', $p->slug) }}">About {{ $p->name }}</a></article>
    @endforeach
    </div>
</div></section>
@endif

<section class="band"><div class="wrap">
    <h2>CBT exams that do not need the internet</h2>
    <p class="lead">One computer in the school holds the exam. The others reach it over your own Wi-Fi.@if (($pcs = $products->where('kind', 'desktop'))->isNotEmpty()) It is part of @foreach ($pcs as $p)<a href="{{ route('app', $p->slug) }}">{{ $p->name }}</a>{{ $loop->last ? '.' : ' and ' }}@endforeach @endif</p>
    <div class="demo" id="demo" data-net="on">
        <div class="flow">
            <div class="node"><div class="ic">{{ Icons::svg('globe', 92) }}</div><b>School portal</b><span>Questions and students</span></div>
            <div class="link net"><div class="wire"><i></i><i></i><i></i><svg class="cut" viewBox="0 0 40 40" aria-hidden="true"><path pathLength="1" d="M8 8l24 24"/><path pathLength="1" d="M32 8L8 32"/></svg></div>Internet, before and after only</div>
            <div class="node"><div class="ic">{{ Icons::svg('monitor-check', 104) }}</div><b>Exam server</b><span>The invigilator's computer</span></div>
            <div class="link wifi"><div class="wire"><i></i><i></i><i></i></div>School Wi-Fi</div>
            <div class="node"><div class="ic pcs">@foreach ([31, 26, 34] as $n)<div class="mini"><div><b data-count="{{ $n }}">{{ $n }}</b>of 40</div><em style="--w:{{ $n / 40 }}"></em></div>@endforeach</div><b>Student computers</b><span>Full screen, answers saved twice</span></div>
        </div>
        <div class="try"><button class="btn" type="button" aria-pressed="false">Cut the internet</button><p role="status">Try it. Watch what happens to the exam.</p></div>
    </div>
    <div class="steps">
        <div><h3>Before the exam</h3><p>Download the exams and student list from the portal, and print PIN slips if you want them.</p></div>
        <div><h3>During the exam</h3><p>Watch every student live. If the Wi-Fi drops they keep writing, and if the power goes you can pause every clock.</p></div>
        <div><h3>After the exam</h3><p>Connect to the internet and upload. Results appear on the portal like any online exam.</p></div>
    </div>
</div></section>

<section class="band pale"><div class="wrap">
    <h2>Before you decide</h2>
    <ul class="guides">@foreach ([['start', 'list-checks', 'Getting started', 'What happens between the first call and the first report card.'], ['safety', 'shield-check', 'Data safety', 'Who can see what, and how records are kept and backed up.'], ['editions', 'layers', 'Which edition?', 'Two ways of recording scores, and how to tell which is yours.'], ['help', 'book-open', 'Help guides', 'Read how everyday jobs are done before you buy.']] as [$r, $i, $t, $l])<li><a href="{{ route($r) }}">{{ Icons::svg($i, 28) }}<h3>{{ $t }}</h3><p>{{ $l }}</p></a></li>@endforeach</ul>
</div></section>

@if ($testimonials->isNotEmpty())
<section class="band ruled"><div class="wrap">
    <h2>What schools say</h2>
    <div class="quotes">@foreach ($testimonials as $t)@include('partials.quote')@endforeach</div>
</div></section>
@endif

@if ($posts->isNotEmpty())
<section class="band"><div class="wrap"><h2>News</h2><div class="posts top2">@foreach ($posts as $post)@include('partials.post')@endforeach</div></div></section>
@endif

@if ($faqs->isNotEmpty())
<section class="band" @if ($testimonials->isEmpty()) style="padding-top:0" @endif><div class="wrap split">
    <div><h2>Questions schools ask</h2><p class="lead">Need something else answered? <a href="{{ route('contact') }}">Send us a message</a>.</p></div>
    @include('partials.faqs')
</div></section>
@endif
@include('partials.call')
@endsection
