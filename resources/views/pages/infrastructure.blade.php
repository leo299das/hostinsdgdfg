@extends('layouts.app')
@section('title', 'Infrastructure & Data Centers — Mine X Hosting')

@section('content')
<section class="page-head">
  <img src="{{ asset('images/it-datacenter-wide.jpg') }}" alt="Mine X Hosting Infrastructure" class="bg">
  <div class="scrim"></div>
  <div class="container">
    <span class="eyebrow">Hardware &amp; Network</span>
    <h1>Enterprise <span>Infrastructure.</span></h1>
    <p>High-clock AMD processors, Gen4 NVMe RAID arrays, multi-region connectivity, and always-on Layer 4/7 DDoS mitigation.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      <div class="card reveal"><div class="card-img"><img src="{{ asset('images/cpu-processor.jpg') }}" alt="AMD CPUs"></div><div class="card-pad"><span class="badge badge-red" style="margin-bottom:0.6rem;">COMPUTE</span><h3 style="font-family:var(--head);margin-bottom:0.35rem;">High-Clock AMD Nodes</h3><p style="color:var(--muted);font-size:0.9rem;">Engineered for strong single-thread performance so Minecraft ticks and bots stay responsive under peak load.</p></div></div>
      <div class="card reveal d-1"><div class="card-img"><img src="{{ asset('images/motherboard-red.jpg') }}" alt="Gen4 NVMe"></div><div class="card-pad"><span class="badge badge-black" style="margin-bottom:0.6rem;">STORAGE</span><h3 style="font-family:var(--head);margin-bottom:0.35rem;">Gen4 NVMe Arrays</h3><p style="color:var(--muted);font-size:0.9rem;">Fast random I/O ensures rapid chunk loading, world saves, and database throughput with zero bottlenecks.</p></div></div>
      <div class="card reveal d-2"><div class="card-img"><img src="{{ asset('images/cyber-security.jpg') }}" alt="DDoS Mitigation"></div><div class="card-pad"><span class="badge badge-red" style="margin-bottom:0.6rem;">SECURITY</span><h3 style="font-family:var(--head);margin-bottom:0.35rem;">DDoS Mitigation</h3><p style="color:var(--muted);font-size:0.9rem;">Continuous traffic scrubbing protects your game server and VPS ports from volumetric floods and bot attacks.</p></div></div>
    </div>
  </div>
</section>

<section class="section section-off">
  <div class="container">
    <div class="sec-head center reveal"><span class="eyebrow">Global Regions</span><h2 class="sec-title">5 strategic deployment zones.</h2></div>
    <div class="grid-4">
      @foreach([
        ['city' => 'Mumbai, India', 'region' => 'South Asia'],
        ['city' => 'Singapore, SEA', 'region' => 'Southeast Asia'],
        ['city' => 'Frankfurt, DE', 'region' => 'Central Europe'],
        ['city' => 'Virginia, US', 'region' => 'North America'],
      ] as $loc)
        <div class="card card-pad reveal"><span class="pulse-red" style="margin-bottom:0.65rem;"></span><h3 style="font-family:var(--head);font-size:1.15rem;">{{ $loc['city'] }}</h3><p style="font-size:0.84rem;color:var(--subtle);">{{ $loc['region'] }}</p></div>
      @endforeach
    </div>
  </div>
</section>
@endsection
