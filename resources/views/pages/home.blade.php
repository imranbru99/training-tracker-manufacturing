@extends('layouts.app')
@section('title', 'Elmhouse')
@section('meta_description', 'Open Elmhouse when the plant in Hanoi needs Training Tracker Manufacturing handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Hanoi · Manufacturing</p>
<h1>Training Tracker Manufacturing</h1>
<p>Open Elmhouse when the plant in Hanoi needs Training Tracker Manufacturing handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Elmhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Elmhouse keeps</h2>
<p class="lede">These six books are the operating record for Training Tracker Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Training Tracker Manufacturing</h3><p>Work order, Batch, Good quantity, Plant note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Training Tracker Manufacturing</h3><p>Account, Contact, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmhouse</h3><p>Payer, Issued, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Hanoi</h3><p>Role title, Shift, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Training Tracker Manufacturing</h3><p>Item, Supplier SKU, Next delivery, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmhouse</h3><p>Next step, Extra note, Happened, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Elmhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@training-tracker-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@training-tracker-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
