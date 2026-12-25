<div>@foreach ($faqs as $f)<details><summary>{{ $f->question }}</summary><p>{!! nl2br(e($f->answer)) !!}</p></details>@endforeach</div>
