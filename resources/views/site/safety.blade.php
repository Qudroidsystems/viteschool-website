@extends('layouts.site')
@use('App\Support\Icons')
@section('title', 'Data safety')
@section('description', 'Who can see what in a Vite Schools portal, and how passwords, payments, records and backups are handled.')
@section('content')
<section class="page lined"><div class="wrap"><p class="over">{{ Icons::svg('shield-check', 22) }}Data safety</p><h1>Student records deserve care</h1><p class="lead">What the portal does to protect them, and what your school needs to do too.</p></div></section>
<section class="band"><div class="wrap"><h2>What the portal does</h2>
<ul class="feats top2">
@foreach ([
    ['school', 'Each school is separate', 'Your school has its own portal at its own web address. Other schools\' staff have no account on it.'],
    ['shield-check', 'People see only their part', 'You decide which pages each role can open. Parents see only the children linked to them.'],
    ['key-round', 'Passwords are not readable', 'They are stored scrambled, so nobody can look one up. Passwords the school hands out have to be changed at first sign-in.'],
    ['clock', 'Reset codes run out', 'A parent\'s reset code lasts 10 minutes and stops working after a few wrong tries.'],
    ['credit-card', 'Card details stay with the payment company', 'Parents type them on Paystack\'s or OPay\'s own page. The portal records that the bill was paid.'],
    ['list-checks', 'Changes leave a trace', 'The activity log keeps a year of staff sign-ins and changes, with the time and the device.'],
    ['database', 'Backups on your schedule', 'Daily, weekly or monthly. Download them, or have a copy emailed if it is small enough.'],
    ['eye-off', 'Leavers lose access', 'Disable an account and that person can no longer sign in. Their past work stays in the records.'],
] as [$i, $t, $b])<li>{{ Icons::svg($i, 28) }}<h3>{{ $t }}</h3><p>{{ $b }}</p></li>@endforeach
</ul></div></section>
<section class="band pale"><div class="wrap split"><div><h2>What your school should do</h2><p class="lead">The portal can only protect records if the logins are looked after.</p></div>
<ul class="ticks big">@foreach (['Give every member of staff their own login, and never share one', 'Let only a few people change scores after they are checked', 'Switch on automatic backups and keep a copy away from the server', 'Disable a leaver\'s account on their last day', 'Keep parents\' phone numbers up to date, because they are used to sign in', 'Ask parents before putting a child\'s photo on the public website'] as $t)<li>{{ Icons::svg('check', 22) }}{{ $t }}</li>@endforeach</ul></div></section>
<section class="band"><div class="wrap"><h2>Found a problem?</h2><p class="lead">If you think someone has seen or changed something they should not have, tell your school first, then <a href="{{ route('contact') }}">tell us</a>. Please do not include passwords or a student's results in the message.</p></div></section>
@include('partials.call')
@endsection
