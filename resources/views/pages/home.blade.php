@extends('layouts.app')
@section('title', 'Timbertable')
@section('meta_description', 'Accra is where Timbertable put Multi Currency Property. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Real estate</p>
<h1>Multi Currency Property</h1>
<p>Accra is where Timbertable put Multi Currency Property. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Timbertable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Timbertable keeps</h2>
<p class="lede">These six books are the operating record for Multi Currency Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Currency Property</h3><p>Property code, Address, Available, Property note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Currency Property</h3><p>Account, Contact, Credit ok, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Timbertable</h3><p>Reference, Chase on, Receipt sent, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Station, Badge, Crew note, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Currency Property</h3><p>Supplier, Item, Supplier SKU, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Timbertable</h3><p>Entry, Happened, Time, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Timbertable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-currency-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-currency-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
