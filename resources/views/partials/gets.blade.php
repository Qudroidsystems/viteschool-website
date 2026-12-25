<div class="gets">
@forelse ($product->status === 'soon' ? [] : $product->downloads as $d)
    <div class="get"><a class="btn" href="{{ route('download', $d) }}" rel="nofollow">{{ \App\Support\Icons::svg($d->platform === 'web' ? 'globe' : 'download', 20) }}{{ $d->platform === 'web' ? 'Open' : 'Get it for '.$d->platformName() }}</a><small>{{ collect([$d->version ? 'Version '.$d->version : null, $d->size()])->filter()->implode(', ') }}</small></div>
@empty
    @if ($product->kind === 'portal' && $product->status === 'available')
    <div><a class="btn" href="{{ route('schools') }}">Find your school's portal</a></div>
    @else
    <div><a class="btn" href="{{ route('contact') }}">{{ ['testing' => 'Ask to try it', 'soon' => 'Tell me when it is ready'][$product->status] ?? 'Ask us for the app' }}</a></div>
    @endif
@endforelse
</div>
