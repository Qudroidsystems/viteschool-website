@if ($shot = $product->screenshots->first())
<img class="shot" src="{{ \App\Support\Text::upload($shot->image) }}" alt="{{ $shot->caption ?: $product->name }}" loading="lazy">
@else
@include('partials.device', ['kind' => $product->drawing ?: 'portal'])
@endif
