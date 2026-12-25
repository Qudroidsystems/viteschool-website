<figure class="quote">
    @if ($t->rating)<div class="stars" role="img" aria-label="{{ $t->rating }} out of 5">@for ($i = 0; $i < $t->rating; $i++){{ \App\Support\Icons::svg('star', 19) }}@endfor</div>@endif
    <blockquote>{!! nl2br(e($t->quote)) !!}</blockquote>
    @if ($t->video_url)<a class="more" href="{{ $t->video_url }}" rel="noopener">Watch the video {{ \App\Support\Icons::svg('external-link', 17) }}</a>@endif
    <figcaption>@if ($t->photo)<img src="{{ \App\Support\Text::upload($t->photo) }}" alt="" loading="lazy">@endif<span><b>{{ $t->person }}</b>{{ collect([$t->role, ($showSchool ?? true) ? $t->school->name : null])->filter()->implode(', ') }}</span></figcaption>
</figure>
