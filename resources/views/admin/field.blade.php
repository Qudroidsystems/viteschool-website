@php
    $kind = $f['type'] ?? 'text';
    $default = ($f['default'] ?? null) instanceof \Closure ? $f['default']() : ($f['default'] ?? null);
    $value = old($name, $value ?? $default);
    $required = str_contains($f['rules'] ?? '', 'required') || (($f['required'] ?? false) && ! ($value ?? null)) || ($kind === 'password' && ! ($record->exists ?? false));
    $bad = $errors->has($name);
@endphp
<div class="fl {{ ($f['half'] ?? false) ? 'h' : '' }}">
@if ($kind === 'checkbox')
    <label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked($errors->any() ? old($name) : $value)>{{ $f['label'] }}</label>
@elseif ($kind === 'checks')
    @php($picked = $errors->any() ? (array) old($name, []) : (array) $value)
    <span class="lab">{{ $f['label'] }}</span><div class="pick">@foreach ($f['options']() as $k => $l)<label class="check"><input type="checkbox" name="{{ $name }}[]" value="{{ $k }}" @checked(in_array($k, $picked))>{{ $l }}</label>@endforeach</div>
@else
    <label for="{{ $name }}">{{ $f['label'] }}@unless ($required) <span style="font-weight:400;color:var(--soft)">(optional)</span>@endunless</label>
    @if (in_array($kind, ['textarea', 'markdown']))
        <textarea id="{{ $name }}" name="{{ $name }}" class="{{ $kind === 'markdown' ? 'md' : '' }}" @if ($bad) aria-invalid="true" @endif>{{ $value }}</textarea>
    @elseif ($kind === 'select')
        <select id="{{ $name }}" name="{{ $name }}" @if ($bad) aria-invalid="true" @endif><option value="">{{ $f['empty'] ?? 'Choose' }}</option>@foreach ($f['options']() as $k => $l)<option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $l }}</option>@endforeach</select>
    @elseif (in_array($kind, ['image', 'installer']))
        @php($saved = $record->$name ?? null)
        @if ($saved)<div class="now">@if ($kind === 'image')<img src="{{ \App\Support\Text::upload($saved) }}" alt="Current picture">@else<b>{{ $record->file_name }}</b>@endif @unless ($f['required'] ?? false)<label class="check"><input type="checkbox" name="remove_{{ $name }}" value="1">Remove it</label>@endunless</div>@endif
        <input id="{{ $name }}" name="{{ $name }}" type="file" accept="{{ $kind === 'image' ? 'image/jpeg,image/png,image/webp' : '.apk,.exe,.msi,.dmg,.pkg,.zip' }}" @if ($bad) aria-invalid="true" @endif>
        <span class="help">{{ $kind === 'image' ? 'JPG, PNG or WebP, up to 5 MB.' : 'This server accepts files up to '.ini_get('upload_max_filesize').'B. For anything bigger, use a link.' }}</span>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $kind }}" value="{{ $kind === 'password' ? '' : ($value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value) }}" @if ($kind === 'password') autocomplete="new-password" @endif @if ($kind === 'number') min="0" @endif @if ($bad) aria-invalid="true" @endif>
    @endif
@endif
@if ($kind === 'markdown')<span class="help">Leave an empty line between paragraphs. ## makes a heading, **bold**, - makes a list, [words](https://address) makes a link.</span>@endif
@if ($kind === 'password' && ($record->exists ?? false))<span class="help">Leave empty to keep the current password.</span>@endif
@if ($f['help'] ?? false)<span class="help">{{ $f['help'] }}</span>@endif
@error($name)<span class="err">{{ $message }}</span>@enderror
</div>
