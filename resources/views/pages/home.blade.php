@extends('layouts.app')
@section('title', 'Swifthall')
@section('meta_description', 'Swifthall keeps Storage Facility on one screen so a local business team in Dhaka can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Local business</p>
<h1>Storage Facility</h1>
<p>Swifthall keeps Storage Facility on one screen so a local business team in Dhaka can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Swifthall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Swifthall keeps</h2>
<p class="lede">These six books are the operating record for Storage Facility. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Storage Facility</h3><p>Job title, Booked for, Charge, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Storage Facility</h3><p>Account, Phone, City, Open balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Swifthall</h3><p>Reference, Chase on, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Phone, Hired, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Storage Facility</h3><p>Supplier contact, Contract until, Tax number, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Swifthall</h3><p>Location, Severity, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Swifthall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@storage-facility-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@storage-facility-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
