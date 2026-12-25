@php($s = ($product ?? $p)->status)
@if ($s !== 'available')<span class="stg">{{ \App\Models\Product::STATUSES[$s] ?? '' }}</span>@endif
