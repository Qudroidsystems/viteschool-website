{{-- Public form field: $name, $label, optional $type, $hint, $half, $required, $auto --}}
<label class="{{ ($half ?? false) ? 'h' : '' }}" for="f-{{ $name }}">{{ $label }} @unless ($required ?? false)<small>(optional)</small>@endunless
@if (($type ?? 'text') === 'textarea')
<textarea id="f-{{ $name }}" name="{{ $name }}" @if ($required ?? false) required @endif @error($name) aria-invalid="true" @enderror>{{ old($name) }}</textarea>
@else
<input id="f-{{ $name }}" name="{{ $name }}" type="{{ $type ?? 'text' }}" @if (($type ?? '') !== 'file') value="{{ old($name) }}" @else accept="image/jpeg,image/png,image/webp" @endif autocomplete="{{ $auto ?? 'off' }}" @if ($required ?? false) required @endif @error($name) aria-invalid="true" @enderror>
@endif
@error($name)<span class="err">{{ $message }}</span>@enderror</label>
