{{-- One score, from the teacher's phone to the parent's. On wide screens JavaScript pins the pictures while the text scrolls. --}}
<section class="band story"><div class="wrap">
    <h2>Follow one score</h2>
    <p class="lead">A teacher types 91. Here is where it goes.</p>
    <div class="trip">
        <ol class="legs">
            <li><div class="tell"><h3>The teacher enters it once</h3><p>In class or at home, on a phone or a computer. The total and grade work themselves out.</p></div>
            <div class="scene s1"><div class="phone"><div class="scr" aria-hidden="true"><div class="bar"><small>SS 2 Science</small><b>Mathematics, exam</b></div><div class="in"><div class="tile entry">@foreach (['Tunde Bello' => 95, 'Zainab Ali' => 88, 'Emeka Obi' => 70] as $n => $v)<span>{{ $n }}</span><b>{{ $v }}</b>@endforeach<span>Adaeze Okafor</span><b class="on"><u>91</u></b></div><div class="tile"><div class="r"><span>Total</span><b class="late">89, A1</b></div><div class="go">Save scores</div></div></div></div></div></div></li>
            <li><div class="tell"><h3>A second teacher checks it</h3><p>Someone you choose vets the subject before anything goes out, and sends it back if a score looks wrong.</p></div>
            <div class="scene s2"><div class="slip" aria-hidden="true"><b>Vetting: Mathematics</b>@foreach (['All 38 scores entered', 'Totals add up', 'No score above 100', 'Ready for the class teacher'] as $n => $l)<div style="--n:{{ $n }}"><svg viewBox="0 0 26 22"><path pathLength="1" d="M3 12l7 7L23 3"/></svg>{{ $l }}</div>@endforeach</div></div></li>
            <li><div class="tell"><h3>The broadsheet fills itself</h3><p>Every subject lands on one sheet for the class, with averages and positions already worked out.</p></div>
            <div class="scene s3"><div class="slip wide" aria-hidden="true"><b>SS 2 Science broadsheet</b><table><tr><th>Name</th><th>Mat</th><th>Eng</th><th>Bio</th><th>Avg</th><th>Pos</th></tr>@foreach ([['Tunde B.', 94, 81, 86, '81.9', '1st'], ['Zainab A.', 90, 78, 80, '79.3', '2nd'], ['Adaeze O.', 89, 70, 79, '76.4', '3rd'], ['Emeka O.', 72, 75, 70, '73.0', '4th']] as $r => $row)<tr class="{{ $r === 2 ? 'me' : '' }}">@foreach ($row as $n => $c)<td>@if ($n)<i style="--n:{{ $r * 5 + $n }}">{{ $c }}</i>@else{{ $c }}@endif</td>@endforeach</tr>@endforeach</table></div></div></li>
            <li><div class="tell"><h3>The report card is ready to print</h3><p>Comments go in beside the scores. Print the whole class at once, with your school's name and logo.</p></div>
            <div class="scene s4"><div class="slip card" aria-hidden="true"><b>Report card</b><p>Adaeze Okafor, SS 2 Science</p><div class="lines">@foreach ([89, 70, 79, 65, 86] as $w)<i style="--w:{{ $w }}%"></i>@endforeach</div><div class="ring"><strong>76.4%</strong>Average<svg viewBox="0 0 104 66"><path pathLength="1" d="M70 6C40-2 4 10 3 34c-1 22 40 30 68 24 26-6 36-26 24-40C86 8 62 4 44 9"/></svg></div><p class="hand">Class teacher: A steady, careful term.</p></div></div></li>
            <li><div class="tell"><h3>Her parents see it that evening</h3><p>The app tells them it is out. They open the report card on their phone and check the fees while they are there.</p></div>
            <div class="scene s5">@include('partials.device', ['kind' => 'parent', 'ping' => 'Adaeze\'s result is out'])</div></li>
        </ol>
        <div class="pin" aria-hidden="true"></div>
    </div>
</div></section>
