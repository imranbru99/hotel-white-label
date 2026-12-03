@extends('layouts.app')
@section('title', 'Hotel White Label')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Hotel White Label at Lanternmill is how a Busan hotel opens the day: who is booked, what is owed, and what is running low.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel White Label</h3><p>Folio, Room, Checked in, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel White Label</h3><p>Guest, Folio, Nights, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanternmill</h3><p>Money record, Net, Tax, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Person, Phone, Hours this week, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel White Label</h3><p>Supplier, Last cost, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanternmill</h3><p>Entry, Follow up, What happened, Severity</p></div></a></div>
</div></section>
@endsection
