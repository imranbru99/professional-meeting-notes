@extends('layouts.app')
@section('title', 'Crownfield')
@section('meta_description', 'Crownfield\'s Professional Meeting Notes is the professional services record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Professional services</p>
<h1>Professional Meeting Notes</h1>
<p>Crownfield\'s Professional Meeting Notes is the professional services record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Crownfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Crownfield keeps</h2>
<p class="lede">These six books are the operating record for Professional Meeting Notes. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Meeting Notes</h3><p>Matter, Opened, Hours, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Meeting Notes</h3><p>Account, Contact, Owner, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crownfield</h3><p>Payer, Due, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Role title, Hourly rate, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Meeting Notes</h3><p>Item, Pack quantity, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crownfield</h3><p>Owner, Severity, Minutes, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Crownfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-meeting-notes.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-meeting-notes.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
