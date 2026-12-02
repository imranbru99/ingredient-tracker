@extends('layouts.app')
@section('title', 'Pebbleworks')
@section('meta_description', 'Ingredient Tracker at Pebbleworks is how a Auckland kitchen opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Restaurant</p>
<h1>Ingredient Tracker</h1>
<p>Ingredient Tracker at Pebbleworks is how a Auckland kitchen opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pebbleworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pebbleworks keeps</h2>
<p class="lede">These six books are the operating record for Ingredient Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Ingredient Tracker</h3><p>Ticket, Table, Covers, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Ingredient Tracker</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebbleworks</h3><p>Money record, Due, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Person, Hourly rate, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Ingredient Tracker</h3><p>Supplier, Pack quantity, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebbleworks</h3><p>Entry, Owner, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pebbleworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@ingredient-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@ingredient-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
