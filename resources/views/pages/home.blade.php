@extends('layouts.app')
@section('title', 'Quarryline')
@section('meta_description', 'Open Quarryline when the fleet in Johannesburg needs Equipment Maintenance Transport handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Transport</p>
<h1>Equipment Maintenance Transport</h1>
<p>Open Quarryline when the fleet in Johannesburg needs Equipment Maintenance Transport handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarryline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarryline keeps</h2>
<p class="lede">These six books are the operating record for Equipment Maintenance Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Equipment Maintenance Transport</h3><p>Asset, Fault, Downtime hours, Odometer</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Equipment Maintenance Transport</h3><p>Account, Contact, Credit ok, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarryline</h3><p>Money record, Payer, Net, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Person, Role title, Hired, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Equipment Maintenance Transport</h3><p>Supplier, Item, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarryline</h3><p>Entry, Time, Owner, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarryline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@equipment-maintenance-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@equipment-maintenance-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
