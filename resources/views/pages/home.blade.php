@extends('layouts.app')
@section('title', 'Mine X Hosting — Enterprise Minecraft & KVM VPS Hosting')

@section('content')
@php $comingSoon = \App\Models\Setting::getValue('coming_soon_mode', '1') === '1'; @endphp
<section class="hero">
  <img src="{{ asset('images/it-datacenter-wide.webp') }}" alt="Enterprise datacenter corridor" class="hero-bg" width="1200" height="800" fetchpriority="high" decoding="async">
  <div class="hero-scrim"></div>
  <canvas id="mx-hero-canvas" aria-hidden="true"></canvas>
  <div class="container hero-grid">
    <div class="reveal">
      <div class="hero-kicker"><span class="pulse-red"></span>@if($comingSoon)<strong style="color:var(--red);margin-right:6px;">COMING SOON</strong>@endif<span id="hero-rotator">Enterprise Game &amp; Cloud Infrastructure</span><span class="mx-caret"></span></div>
      <h1>@if($comingSoon)Launching soon.<br><span>Built for creators.</span>@else Reliable hosting.<br><span>Built to scale.</span>@endif</h1>
      <p class="lead">Mine X Hosting is preparing our high-clock AMD Minecraft and KVM Cloud VPS infrastructure. Preview plans below, join our launch waitlist, or apply for our <strong>Creator Engagement</strong> program ahead of day one.</p>
      <div class="hero-btns">
        @if($comingSoon)
          <a href="{{ route('creators') }}" class="btn btn-red btn-lg"><i class="fa-solid fa-star"></i> Creator Engagement &amp; Waitlist</a>
          <a href="{{ route('minecraft') }}" class="btn btn-outline-white btn-lg"><i class="fa-solid fa-cubes"></i> Preview Plans (Coming Soon)</a>
        @else
          <a href="{{ route('minecraft') }}" class="btn btn-red btn-lg"><i class="fa-solid fa-cubes"></i> Order Minecraft — From ₹25</a>
          <a href="{{ route('vps') }}" class="btn btn-outline-white btn-lg"><i class="fa-solid fa-server"></i> View KVM VPS</a>
        @endif
      </div>
      <div class="hero-stats">
        <div><strong data-count="99.9" data-decimals="1" data-suffix="%">99.9<span>%</span></strong><small>Target Uptime SLA</small></div>
        <div><strong data-count="5" data-prefix="&lt;" data-suffix="m">&lt;5<span>m</span></strong><small>Ticket Support</small></div>
        <div><strong data-count="4200" data-suffix="+">4200<span>+</span></strong><small>Servers Deployed</small></div>
      </div>
    </div>

    <div class="hero-visual reveal d-2">
      <div class="hv-img tall"><img src="{{ asset('images/datacenter-corridor.webp') }}" alt="Mine X datacenter corridor" width="900" height="506" fetchpriority="high" decoding="async"></div>
      <div class="hv-img"><img src="{{ asset('images/hardware-macro.webp') }}" alt="High-density server heatsink" width="800" height="1200" decoding="async"></div>
      <div class="hv-img"><img src="{{ asset('images/cpu-processor.webp') }}" alt="AMD processor hardware" width="760" height="506" fetchpriority="high" decoding="async"></div>
    </div>
  </div>
</section>

<div class="ticker" aria-hidden="true">
  <div class="ticker-track">
    <span class="ticker-item">COMING SOON · LAUNCHING SHORTLY</span><span class="ticker-item">•</span>
    <span class="ticker-item">CREATOR ENGAGEMENT PROGRAM OPEN</span><span class="ticker-item">•</span>
    <span class="ticker-item">MINECRAFT BUDGET FROM ₹25/MO</span><span class="ticker-item">•</span>
    <span class="ticker-item">AMD PERFORMANCE NODES</span><span class="ticker-item">•</span>
    <span class="ticker-item">KVM CLOUD VPS FULL ROOT</span><span class="ticker-item">•</span>
    <span class="ticker-item">COMING SOON · LAUNCHING SHORTLY</span><span class="ticker-item">•</span>
    <span class="ticker-item">CREATOR ENGAGEMENT PROGRAM OPEN</span><span class="ticker-item">•</span>
    <span class="ticker-item">MINECRAFT BUDGET FROM ₹25/MO</span><span class="ticker-item">•</span>
    <span class="ticker-item">AMD PERFORMANCE NODES</span><span class="ticker-item">•</span>
    <span class="ticker-item">KVM CLOUD VPS FULL ROOT</span>
  </div>
</div>

<section class="section">
  <div class="container">
    <div class="sec-head-row reveal">
      <div><span class="eyebrow">Hosting Catalog</span><h2 class="sec-title">Enterprise solutions for every workload.</h2></div>
      <a href="{{ route('register') }}" class="btn btn-black">Create Client Account</a>
    </div>
    <div class="grid-3">
      @foreach($categories as $cat)
        @php $catWebp = preg_replace('/\.jpe?g$/i', '.webp', $cat->image ?: 'images/server-racks-dark.jpg'); @endphp
        <div class="card reveal">
          <div class="card-img"><img src="{{ asset($catWebp) }}" alt="{{ $cat->name }}" width="760" height="506" loading="lazy" decoding="async"></div>
          <div class="card-pad">
            <span class="badge badge-outline-red" style="margin-bottom:0.7rem;">{{ strtoupper($cat->type) }}</span>
            <h3 style="font-family:var(--head);font-size:1.3rem;color:var(--black);margin-bottom:0.45rem;">{{ $cat->name }}</h3>
            <p style="font-size:0.9rem;color:var(--muted);margin-bottom:1.25rem;">{{ $cat->description }}</p>
            <a href="{{ $cat->type === 'vps' ? route('vps') : route('minecraft') }}" class="btn btn-outline btn-sm" style="width:100%;">Explore {{ $cat->name }} <i class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section section-off">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="eyebrow">E-Commerce Store</span>
      <h2 class="sec-title">Popular server plans.</h2>
      <p class="sec-desc">Select any plan to configure billing cycle, location, and software, then pay via FamPay UPI and track provisioning inside your dashboard.</p>
    </div>
    <div class="grid-3">
      @foreach($featuredPlans as $plan)
        @php $planWebp = preg_replace('/\.jpe?g$/i', '.webp', $plan->image ?: 'images/server-racks-dark.jpg'); @endphp
        <div class="plan-card {{ $plan->is_featured ? 'featured' : '' }} reveal">
          <div class="plan-top-img">
            <img src="{{ asset($planWebp) }}" alt="{{ $plan->name }}" width="760" height="506" loading="lazy" decoding="async">
            @if($plan->badge)<span class="badge badge-red">{{ $plan->badge }}</span>@endif
          </div>
          <div class="plan-card-body">
            <div>
              <div style="font-family:var(--mono);font-size:0.7rem;color:var(--red);text-transform:uppercase;">{{ $plan->category->name }}</div>
              <div class="plan-title">{{ $plan->name }}</div>
              <div class="plan-price"><strong>₹{{ number_format($plan->price_monthly, 0) }}</strong><span>/month</span></div>
              <ul class="plan-spec-list">
                <li><i class="fa-solid fa-microchip"></i> {{ $plan->cpu }}</li>
                <li><i class="fa-solid fa-memory"></i> {{ $plan->ram_gb }} GB RAM</li>
                <li><i class="fa-solid fa-hard-drive"></i> {{ $plan->storage_gb }} GB {{ $plan->storage_type }}</li>
              </ul>
            </div>
            <a href="{{ $comingSoon ? route('creators') : route('store.configure', $plan->slug) }}" class="btn {{ $plan->is_featured ? 'btn-red' : 'btn-black' }}" style="width:100%;"><i class="fa-solid {{ $comingSoon ? 'fa-clock' : 'fa-cart-plus' }}"></i> {{ $comingSoon ? 'Coming Soon · Join Waitlist' : 'Order Now' }}</a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="sec-head-row reveal">
      <div><span class="eyebrow">Data Center &amp; Operations</span><h2 class="sec-title">Built on dependable infrastructure.</h2></div>
      <a href="{{ route('infrastructure') }}" class="btn btn-outline">View Infrastructure <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="mosaic">
      <div class="mosaic-item reveal" style="grid-column:span 7;min-height:330px;">
        <img src="{{ asset('images/server-racks-dark.webp') }}" alt="Redundant server racks" width="900" height="505" loading="lazy" decoding="async">
        <div class="mosaic-cap"><small>Datacenter Architecture</small><strong>High-Density Rack Corridors</strong></div>
      </div>
      <div class="mosaic-item reveal d-1" style="grid-column:span 5;min-height:330px;">
        <img src="{{ asset('images/it-cloud-engineer.webp') }}" alt="Cloud infrastructure engineer" width="760" height="506" loading="lazy" decoding="async">
        <div class="mosaic-cap"><small>Manual Provisioning</small><strong>Verified by Engineers</strong></div>
      </div>
      <div class="mosaic-item reveal" style="grid-column:span 4;">
        <img src="{{ asset('images/motherboard-red.webp') }}" alt="Server motherboard closeup" width="760" height="570" loading="lazy" decoding="async">
        <div class="mosaic-cap"><small>Compute</small><strong>AMD High-Clock Cores</strong></div>
      </div>
      <div class="mosaic-item reveal d-1" style="grid-column:span 4;">
        <img src="{{ asset('images/it-support-team.webp') }}" alt="IT support operations team" width="760" height="506" loading="lazy" decoding="async">
        <div class="mosaic-cap"><small>Support Desk</small><strong>Dedicated Ticket System</strong></div>
      </div>
      <div class="mosaic-item reveal d-2" style="grid-column:span 4;">
        <img src="{{ asset('images/cyber-security.webp') }}" alt="Network security mitigation" width="760" height="506" loading="lazy" decoding="async">
        <div class="mosaic-cap"><small>Security</small><strong>Always-On DDoS Filtering</strong></div>
      </div>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="eyebrow">How Ordering Works</span>
      <h2 class="sec-title">Simple, transparent provisioning.</h2>
      <p class="sec-desc">Every order is tracked by invoice, verified via FamPay UPI, and provisioned manually in Pterodactyl by our team.</p>
    </div>
    <div class="grid-4">
      <div style="border:1px solid var(--line-dark);padding:1.6rem;border-radius:var(--r-md);" class="reveal"><span class="badge badge-red" style="margin-bottom:1rem;">STEP 01</span><h3 style="font-family:var(--head);margin-bottom:0.4rem;">Choose Plan</h3><p style="font-size:0.88rem;color:rgba(255,255,255,0.68);">Pick Minecraft Budget, AMD Performance, or KVM VPS and configure cycle &amp; region.</p></div>
      <div style="border:1px solid var(--line-dark);padding:1.6rem;border-radius:var(--r-md);" class="reveal d-1"><span class="badge badge-red" style="margin-bottom:1rem;">STEP 02</span><h3 style="font-family:var(--head);margin-bottom:0.4rem;">Pay via FamPay</h3><p style="font-size:0.88rem;color:rgba(255,255,255,0.68);">Scan the live UPI QR code or tap Open FamPay, then submit your 12-digit UTR reference.</p></div>
      <div style="border:1px solid var(--line-dark);padding:1.6rem;border-radius:var(--r-md);" class="reveal d-2"><span class="badge badge-red" style="margin-bottom:1rem;">STEP 03</span><h3 style="font-family:var(--head);margin-bottom:0.4rem;">Manual Setup</h3><p style="font-size:0.88rem;color:rgba(255,255,255,0.68);">Admin approves your invoice, creates your Pterodactyl server manually, and enters IP/URL.</p></div>
      <div style="border:1px solid var(--line-dark);padding:1.6rem;border-radius:var(--r-md);" class="reveal d-3"><span class="badge badge-red" style="margin-bottom:1rem;">STEP 04</span><h3 style="font-family:var(--head);margin-bottom:0.4rem;">Manage &amp; Support</h3><p style="font-size:0.88rem;color:rgba(255,255,255,0.68);">View credentials inside your dashboard and open support tickets anytime.</p></div>
    </div>
  </div>
</section>

<section class="section" id="creator-engagement">
  <div class="container">
    <div class="card card-pad reveal" style="background:var(--black);color:#fff;border-color:var(--black);border-left:5px solid var(--red);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1.5rem;padding:2.5rem 2rem;">
      <div style="max-width:640px;">
        <span class="badge badge-red" style="margin-bottom:0.8rem;">COMING SOON · CREATOR ENGAGEMENT</span>
        <h2 style="font-family:var(--head);font-size:clamp(1.6rem,3vw,2.2rem);line-height:1.12;color:#fff;margin-bottom:0.5rem;">Partner with Mine X Hosting before launch.</h2>
        <p style="color:rgba(255,255,255,0.72);font-size:0.95rem;">Are you a YouTuber, streamer, Discord owner, or Minecraft community creator? Apply for early-access launch servers, custom promo codes, and sponsorships while we prepare our VPS nodes.</p>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('creators') }}#apply" class="btn btn-red btn-lg"><i class="fa-solid fa-star"></i> Apply as Creator</a>
        <a href="{{ route('creators') }}#waitlist" class="btn btn-outline-white btn-lg"><i class="fa-solid fa-bell"></i> Join Waitlist</a>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="sec-head center reveal"><span class="eyebrow">Customer Feedback</span><h2 class="sec-title">Trusted by server administrators.</h2></div>
    <div class="grid-3">
      <div class="card card-pad reveal"><div style="color:var(--red);letter-spacing:2px;margin-bottom:0.75rem;">★★★★★</div><p style="color:var(--ink);margin-bottom:1.25rem;">"Recently purchased a server from Mine X Hosting and server performance is good and lag-free. It handles all server load easily."</p><strong style="color:var(--black);">SuperAryan | ggs</strong><div style="font-size:0.8rem;color:var(--subtle);">Survival Network Admin</div></div>
      <div class="card card-pad reveal d-1"><div style="color:var(--red);letter-spacing:2px;margin-bottom:0.75rem;">★★★★★</div><p style="color:var(--ink);margin-bottom:1.25rem;">"Overall Rating: 9.5/10 — Panel: 10/10, Ping: 9/10, Performance: 8.5/10, Support: 10/10, Pricing: 9/10, Uptime: 10/10."</p><strong style="color:var(--black);">BABU G</strong><div style="font-size:0.8rem;color:var(--subtle);">Developer &amp; Bot Creator</div></div>
      <div class="card card-pad reveal d-2"><div style="color:var(--red);letter-spacing:2px;margin-bottom:0.75rem;">★★★★★</div><p style="color:var(--ink);margin-bottom:1.25rem;">"My Factions server hits 150 players during events and not a single hiccup. The DDoS protection is legit — we stayed online."</p><strong style="color:var(--black);">SteelKnight_PvP</strong><div style="font-size:0.8rem;color:var(--subtle);">Factions Server Owner</div></div>
    </div>
  </div>
</section>
@endsection
