{{-- Drawn header picture. $art: features | apps | schools | contact --}}
<div class="headart {{ $art }}" aria-hidden="true">
@if ($art === 'features')
    @foreach (['table-2', 'credit-card', 'calendar-days', 'monitor-check', 'banknote', 'book-open', 'messages-square', 'graduation-cap'] as $n => $i)<span style="--n:{{ $n }}">{{ \App\Support\Icons::svg($i, 34) }}</span>@endforeach
@elseif ($art === 'apps')
    @include('partials.device', ['kind' => 'portal'])@include('partials.device', ['kind' => 'parent'])
@elseif ($art === 'schools')
    <svg viewBox="0 0 520 60" preserveAspectRatio="none"><path d="M0 8Q260 74 520 8" /></svg>
    @foreach ($flags as $n => $flag)<span style="--n:{{ $n }};--drop:{{ [17, 33, 40, 33, 17][$n] }}px" @class(['pic' => $flag?->logo])>@if ($flag?->logo)<img src="{{ \App\Support\Text::upload($flag->logo) }}" alt="">@else{{ $flag?->initials() ?? '★' }}@endif</span>@endforeach
@else
    <p style="--n:0">Can we see it with our own classes?</p><p class="us" style="--n:1">Yes. When is a good time to call?</p><p style="--n:2">Tomorrow, after assembly.</p>
@endif
</div>
