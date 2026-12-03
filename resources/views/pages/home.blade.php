@extends('layouts.app')
@section('title', 'Silverpoint')
@section('meta_description', 'In Mumbai, Silverpoint runs All in One Business as the daily book of the desk, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mumbai · Local business</p>
<h1>All in One Business</h1>
<p>In Mumbai, Silverpoint runs All in One Business as the daily book of the desk, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverpoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverpoint keeps</h2>
<p class="lede">These six books are the operating record for All in One Business. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>All in One Business</h3><p>Job title, Booked for, Charge, Location</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · All in One Business</h3><p>Account, Phone, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverpoint</h3><p>Reference, Chase on, Currency, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mumbai</h3><p>Person, Role title, Shift, Hourly rate</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · All in One Business</h3><p>Supplier, Item, Supplier SKU, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverpoint</h3><p>Entry, Happened, Owner, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverpoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@all-in-one-business.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@all-in-one-business.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
