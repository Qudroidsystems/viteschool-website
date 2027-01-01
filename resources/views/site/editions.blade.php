@extends('layouts.site')
@use('App\Support\Icons')
@section('title', 'Which edition?')
@section('description', 'Classic records CA 1, CA 2, CA 3 and an exam for every subject. X lets each class have its own assessments.')
@section('content')
@php($to = fn ($slug, $name) => isset($products[$slug]) ? new \Illuminate\Support\HtmlString('<a href="'.e(route('app', $slug)).'">'.e($products[$slug]->name).'</a>') : $name)
<section class="page lined"><div class="wrap"><p class="over">{{ Icons::svg('layers', 22) }}Which edition?</p><h1>Two editions, chosen by how you record scores</h1><p class="lead">Nearly everything else is the same: fees, attendance, CBT, payroll, messages and the school website.</p></div></section>
<section class="band"><div class="wrap">
<div class="editions" id="pick">
<article><span class="tagx">Classic</span><h2>Every subject has the same tests</h2><p>You record CA 1, CA 2, CA 3 and an exam for every subject, in every class.</p>
<table aria-label="Example Classic score sheet"><tr><th>Subject</th><th>CA 1</th><th>CA 2</th><th>CA 3</th><th>Exam</th></tr><tr><td>English</td><td>70</td><td>74</td><td>72</td><td>68</td></tr><tr><td>Biology</td><td>78</td><td>81</td><td>75</td><td>80</td></tr></table></article>
<article><span class="tagx x">X</span><h2>Classes are assessed differently</h2><p>You choose the assessments class by class, and can use GPA where your school needs it.</p>
<table aria-label="Example X score sheets for two classes"><tr><th>JSS 1</th><th>Test</th><th>Project</th><th>Exam</th></tr><tr><td>English</td><td>16</td><td>18</td><td>52</td></tr><tr><th>SS 3</th><th>Test</th><th>Mock</th><th>GPA</th></tr><tr><td>Biology</td><td>24</td><td>61</td><td>4.0</td></tr></table></article>
</div></div></section>
<section class="band pale"><div class="wrap"><h2>Side by side</h2>
<div class="cmp" tabindex="0" role="region" aria-label="Comparison of the two editions"><table><thead><tr><th scope="col">&nbsp;</th><th scope="col">Classic</th><th scope="col">X</th></tr></thead><tbody>
<tr><th scope="row">Assessments</th><td>CA 1, CA 2, CA 3 and Exam</td><td>Set for each class</td></tr>
<tr><th scope="row">GPA</th><td>No</td><td>Where the school uses it</td></tr>
<tr><th scope="row">Report cards approved before release</th><td>Subject scores are vetted</td><td>Subject scores are vetted, then the principal approves each class</td></tr>
<tr><th scope="row">Checking a printed report card</th><td>With the school</td><td>Scan its QR code to compare it with the portal</td></tr>
<tr><th scope="row">Report cards by link</th><td>Parents sign in to download</td><td>Parents sign in, or open a private link that expires</td></tr>
<tr><th scope="row">Phone app</th><td>{{ $to('vite-schools-v1', 'Vite Schools v1') }}</td><td>{{ $to('vite-schools-v2', 'Vite Schools v2') }}</td></tr>
<tr><th scope="row">Computer app</th><td>{{ $to('viteschool-classic', 'Viteschool Classic') }}</td><td>{{ $to('viteschool-x', 'Viteschool X') }}</td></tr>
</tbody></table></div></div></section>
<section class="band"><div class="wrap split"><div><h2>Already using Vite Schools?</h2></div><p class="lead" style="margin:0">You do not need to choose. <a href="{{ route('schools') }}">Find your school</a> and its page shows the right apps. If you are not sure which edition suits a new school, send us one of your report cards with the student's name covered, and we will tell you.</p></div></section>
@include('partials.call')
@endsection
