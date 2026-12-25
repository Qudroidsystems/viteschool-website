<article>@if ($post->image)<img src="{{ \App\Support\Text::upload($post->image) }}" alt="" loading="lazy">@endif
<h3><a href="{{ route('post', $post->slug) }}">{{ $post->title }}</a></h3>@if ($post->published_on)<time datetime="{{ $post->published_on->toDateString() }}">{{ $post->published_on->format('j F Y') }}</time>@endif
@if ($post->summary)<p>{{ $post->summary }}</p>@endif</article>
