@extends('layouts.app')
@section('title', 'KVM Cloud VPS — Mine X Hosting')

@section('content')
@php $comingSoon = \App\Models\Setting::getValue('coming_soon_mode', '1') === '1'; @endphp
<section class="page-head">
  <img src="{{ asset('images/server-racks-dark.jpg') }}" alt="KVM Cloud VPS infrastructure" class="bg">
  <div class="scrim"></div>
  <div class="container">
    <span class="eyebrow">@if($comingSoon)<span class="pulse-red" style="margin-right:6px;"></span>COMING SOON · @endif Virtual Private Servers · Full Root SSH</span>
    <h1>KVM Cloud <span>VPS.</span></h1>
    <p>Dedicated vCPU cores, Gen4 NVMe storage, and DDoS-shielded connectivity for Discord bots, web apps, game proxies, and production backends.@if($comingSoon) Public VPS orders are <strong>coming soon</strong> — apply for Creator Engagement or join the waitlist.@endif</p>
    @if($comingSoon)
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:1.25rem;">
        <a href="{{ route('creators') }}#apply" class="btn btn-red"><i class="fa-solid fa-star"></i> Creator Engagement</a>
        <a href="{{ route('creators') }}#waitlist" class="btn btn-outline-white"><i class="fa-solid fa-bell"></i> Join Launch Waitlist</a>
      </div>
    @endif
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3">
      @foreach($vps?->plans ?? [] as $plan)
        <div class="plan-card {{ $plan->is_featured ? 'featured' : '' }} reveal">
          <div class="plan-top-img">
            <img src="{{ asset($plan->image ?: 'images/dev-terminal.jpg') }}" alt="{{ $plan->name }}">
            @if($plan->badge)<span class="badge badge-red">{{ $plan->badge }}</span>@endif
          </div>
          <div class="plan-card-body">
            <div>
              <div class="plan-title">{{ $plan->name }}</div>
              <p style="font-size:0.84rem;color:var(--subtle);margin-top:2px;">{{ $plan->description }}</p>
              <div class="plan-price">@if($plan->requires_quote)<strong>Custom</strong><span>via ticket</span>@else<strong>₹{{ number_format($plan->price_monthly, 0) }}</strong><span>/month</span>@endif</div>
              <ul class="plan-spec-list">
                <li><i class="fa-solid fa-microchip"></i> {{ $plan->cpu }}</li>
                <li><i class="fa-solid fa-memory"></i> {{ $plan->ram_gb }} GB RAM</li>
                <li><i class="fa-solid fa-hard-drive"></i> {{ $plan->storage_gb }} GB {{ $plan->storage_type }}</li>
                @foreach($plan->features ?? [] as $feat)<li><i class="fa-solid fa-check"></i> {{ $feat }}</li>@endforeach
              </ul>
            </div>
            <a href="{{ $comingSoon ? route('creators') : route('store.configure', $plan->slug) }}" class="btn {{ $plan->is_featured ? 'btn-red' : 'btn-black' }}" style="width:100%;">{{ $comingSoon ? 'Coming Soon · Join Waitlist' : ($plan->requires_quote ? 'Request Quote via Ticket' : 'Configure & Order') }}</a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endsection
