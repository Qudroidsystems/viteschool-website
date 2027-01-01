{{-- One school with its logo and details. $s is the School; its products are loaded by the controller. --}}
@use('App\Support\Icons')
<article class="scard tilt">
    <a class="plate" href="{{ route('school', $s->slug) }}" tabindex="-1" aria-hidden="true">@if ($s->logo)<img src="{{ \App\Support\Text::upload($s->logo) }}" alt="" loading="lazy" style="view-transition-name:school-{{ $s->id }}">@else<span class="badge" style="view-transition-name:school-{{ $s->id }}">{{ $s->initials() }}</span>@endif</a>
    <div class="about">
        <h3><a href="{{ route('school', $s->slug) }}">{{ $s->name }}</a></h3>
        @if ($s->motto)<p class="motto">{{ $s->motto }}</p>@endif
        <ul class="bits">
            @if ($s->location)<li>{{ Icons::svg('map-pin', 18) }}{{ $s->location }}</li>@endif
            @if ($s->product)<li>{{ Icons::svg('smartphone', 18) }}{{ $s->product->name }}</li>@endif
            @if ($s->desktopProduct)<li>{{ Icons::svg('monitor', 18) }}{{ $s->desktopProduct->name }}</li>@endif
        </ul>
        <div class="go2">@if ($s->portal_url)<a class="btn" href="{{ $s->portal_url }}" rel="noopener">Open portal {{ Icons::svg('arrow-up-right', 18) }}</a>@endif<a class="more" href="{{ route('school', $s->slug) }}">Details<span class="sr"> about {{ $s->name }}</span></a></div>
    </div>
</article>
