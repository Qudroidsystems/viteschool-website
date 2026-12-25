{{-- A drawn example, used until real screenshots are uploaded. $kind is one of Product::DRAWINGS --}}
@if ($kind === 'teacher')
<div class="phone" role="img" aria-label="Example of the app on a phone: a teacher entering scores"><div class="scr" aria-hidden="true">
    <div class="bar"><small>JSS 2 Gold</small><b>Mathematics, CA 2</b></div>
    <div class="in">
        <div class="tile entry">@foreach (['Abubakar Musa' => 82, 'Chioma Eze' => 91, 'Daniel Ojo' => 67, 'Fatima Sani' => 88, 'Grace Ade' => 74, 'Ibrahim Yusuf' => ''] as $n => $s)<span>{{ $n }}</span><b class="{{ $s === '' ? 'on' : '' }}">{!! $s === '' ? '&nbsp;' : $s !!}</b>@endforeach</div>
        <div class="tile"><div class="r"><span>Entered</span><b>5 of 32</b></div><div class="go">Save scores</div></div>
    </div>
    <div class="tabs">@foreach (['house', 'pencil-line', 'clipboard-check', 'user-round'] as $i){{ \App\Support\Icons::svg($i, 21) }}@endforeach</div>
</div></div>
@elseif ($kind === 'parent')
<div class="phone" role="img" aria-label="Example of the app on a phone: a child's results, fees and attendance"><div class="scr" aria-hidden="true">
    @isset($ping)<div class="ping">{{ \App\Support\Icons::svg('bell', 17) }}{{ $ping }}</div>@endisset
    <div class="bar"><small>First term</small><b>Adaeze's page</b></div>
    <div class="in">
        <div class="tile"><div class="r"><span>Average</span><span>3rd of 38</span></div><b class="big">76.4%</b><div class="go">Report card</div></div>
        <div class="tile"><div class="r"><span>School fees</span><b style="color:#16a34a">Paid</b></div><div class="r"><span>Balance</span><b>₦0</b></div></div>
        <div class="tile">Attendance<div class="dots">@foreach (range(1, 20) as $d)<i class="{{ $d === 7 ? 'l' : ($d === 13 ? 'a' : '') }}"></i>@endforeach</div></div>
    </div>
    <div class="tabs">@foreach (['house', 'bell', 'calendar-days', 'user-round'] as $i){{ \App\Support\Icons::svg($i, 21) }}@endforeach</div>
</div></div>
@elseif ($kind === 'office')
<div class="pc desk" role="img" aria-label="Example of the computer app: the portal's menu, tabs and a class list"><div class="lid"><div class="scr off" aria-hidden="true">
    <nav><b>Menu</b>@foreach (['Students', 'Results', 'Payments', 'Timetable', 'Offline CBT'] as $n)<span class="{{ $n === 'Results' ? 'on' : '' }}">{{ $n }}</span>@endforeach</nav>
    <div class="m"><div class="tb"><span>Results</span><span>Payments</span></div><table>@foreach (['Abubakar Musa' => 82, 'Chioma Eze' => 91, 'Daniel Ojo' => 67, 'Fatima Sani' => 88] as $n => $v)<tr><td>{{ $n }}</td><td>{{ $v }}</td></tr>@endforeach</table></div>
</div></div><div class="base"></div></div>
@elseif ($kind === 'exam')
<div class="pc desk" role="img" aria-label="Example of the exam screen on a computer"><div class="lid"><div class="scr cbt" aria-hidden="true">
    <div class="r"><span>Biology, question 12 of 40</span><span data-clock="1458">24:18</span></div>
    <div>Which part of the cell controls its activities?</div>
    <div class="o">A. Cell wall</div><div class="o on">B. Nucleus</div><div class="o">C. Vacuole</div><div class="o">D. Cytoplasm</div>
</div></div><div class="base"></div></div>
@elseif ($kind === 'fees')
<div class="pc" role="img" aria-label="Example of the portal on a laptop: today's fee payments"><div class="lid"><div class="scr fees" aria-hidden="true">
    <div class="r"><b>Payments today</b><b>₦412,500</b></div>
    @foreach (['Adaeze Okafor' => ['₦85,000', 'Paid'], 'Musa Abubakar' => ['₦60,000', 'Paid'], 'Grace Ade' => ['₦42,500', 'Part'], 'Daniel Ojo' => ['₦85,000', 'Paid']] as $n => [$v, $st])<div class="r"><span>{{ $n }}</span><span>{{ $v }}</span><em class="{{ $st === 'Part' ? 'w' : '' }}">{{ $st }}</em></div>@endforeach
</div></div><div class="base"></div></div>
@else
<div class="pc" role="img" aria-label="Example of the portal on a laptop"><div class="lid"><div class="scr adm" aria-hidden="true">
    <nav>@foreach (['house', 'users', 'table-2', 'wallet', 'bell'] as $i){{ \App\Support\Icons::svg($i, 19) }}@endforeach</nav>
    <div class="m"><div class="k"><div>Students<b>642</b></div><div>Fees paid<b>81%</b></div></div>
    <div class="bars">@foreach ([52, 70, 61, 84, 76, 92, 66, 88, 73] as $h)<i style="height:{{ $h }}%"></i>@endforeach</div></div>
</div></div><div class="base"></div></div>
@endif
