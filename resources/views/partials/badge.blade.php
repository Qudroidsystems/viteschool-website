@if ($school->logo)<img class="badge" src="{{ \App\Support\Text::upload($school->logo) }}" alt="" loading="lazy">@else<span class="badge" aria-hidden="true">{{ $school->initials() }}</span>@endif
