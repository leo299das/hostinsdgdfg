@extends('layouts.app')
@section('title', 'About Us — Mine X Hosting')

@section('content')
<section class="page-head">
  <img src="{{ asset('images/it-support-team.jpg') }}" alt="Mine X Hosting Team" class="bg">
  <div class="scrim"></div>
  <div class="container">
    <span class="eyebrow">Who We Are</span>
    <h1>Built by gamers.<br><span>Engineered for reliability.</span></h1>
    <p>Mine X Hosting delivers honest, high-performance Minecraft and KVM Cloud VPS hosting with transparent pricing and human-verified setup.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:center;">
    <div class="reveal">
      <span class="eyebrow">Our Mission</span>
      <h2 class="sec-title" style="margin-bottom:1rem;">Raw hardware power without hidden fees.</h2>
      <p style="color:var(--muted);margin-bottom:1rem;">We built Mine X Hosting to give creators, communities, and developers dependable servers backed by straightforward billing, direct FamPay UPI payments, and fast support tickets.</p>
      <p style="color:var(--muted);margin-bottom:1.5rem;">Every server order is manually provisioned inside Pterodactyl by our administrators so you receive verified IP, port, and panel credentials right inside your dashboard.</p>
      <a href="{{ route('minecraft') }}" class="btn btn-red">Explore Plans</a>
    </div>
    <div class="card reveal d-1"><img src="{{ asset('images/it-cloud-engineer.jpg') }}" alt="Engineer managing racks" style="width:100%;height:360px;object-fit:cover;"></div>
  </div>
</section>
@endsection
