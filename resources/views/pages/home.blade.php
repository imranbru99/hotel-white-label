@extends('layouts.app')
@section('title', 'Lanternmill')
@section('meta_description', 'Hotel White Label at Lanternmill is how a Busan hotel opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Hospitality</p>
<h1>Hotel White Label</h1>
<p>Hotel White Label at Lanternmill is how a Busan hotel opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lanternmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lanternmill keeps</h2>
<p class="lede">These six books are the operating record for Hotel White Label. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel White Label</h3><p>Folio, Room, Checked in, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel White Label</h3><p>Guest, Folio, Nights, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanternmill</h3><p>Money record, Net, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Person, Phone, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel White Label</h3><p>Supplier, Last cost, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanternmill</h3><p>Entry, Follow up, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lanternmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-white-label.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-white-label.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
