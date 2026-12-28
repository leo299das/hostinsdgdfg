@extends('layouts.app')
@section('title', 'Configure ' . $plan->name . ' — Mine X Hosting')

@section('content')
<section class="section section-off">
  <div class="container">
    <div class="eyebrow">{{ $plan->category->name }}</div>
    <h1 class="sec-title" style="margin-bottom:2rem;">Configure {{ $plan->name }}</h1>

    <div class="split-layout split-layout-config">
      <form action="{{ route('store.add', $plan->slug) }}" method="POST" class="card card-pad">
        @csrf
        <div class="form-group">
          <label class="form-label" for="hostname">Server Label / Hostname</label>
          <input id="hostname" name="hostname" type="text" class="form-control" placeholder="e.g. play.myserver.in or bot-node-1" value="{{ old('hostname') }}" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="cfg-cycle">Billing Cycle</label>
          <select id="cfg-cycle" name="billing_cycle" class="form-control">
            <option value="monthly" data-price="{{ $plan->priceForCycle('monthly') }}">Monthly — ₹{{ number_format($plan->priceForCycle('monthly'), 0) }}</option>
            <option value="quarterly" data-price="{{ $plan->priceForCycle('quarterly') }}">Quarterly (-10%) — ₹{{ number_format($plan->priceForCycle('quarterly'), 0) }}</option>
            <option value="yearly" data-price="{{ $plan->priceForCycle('yearly') }}">Yearly (-20%) — ₹{{ number_format($plan->priceForCycle('yearly'), 0) }}</option>
          </select>
        </div>
        <div class="grid-2">
          <div class="form-group">
            <label class="form-label">Preferred Location</label>
            <select name="location" class="form-control">
              <option>Mumbai, India</option><option>Singapore, SEA</option><option>Frankfurt, Germany</option><option>London, UK</option><option>Virginia, US East</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">{{ $plan->category->type === 'vps' ? 'Operating System' : 'Server Software' }}</label>
            <select name="software_os" class="form-control">
              @if($plan->category->type === 'vps')
                <option>Ubuntu 24.04 LTS</option><option>Ubuntu 22.04 LTS</option><option>Debian 12</option><option>AlmaLinux 9</option>
              @else
                <option>Paper 1.21.x</option><option>Purpur 1.21.x</option><option>Spigot</option><option>Forge / NeoForge</option><option>Fabric</option><option>Bedrock Edition</option>
              @endif
            </select>
          </div>
        </div>
        <p style="font-size:0.84rem;color:var(--subtle);background:var(--off);border:1px solid var(--line);padding:12px;border-radius:6px;margin-bottom:1.25rem;">
          <i class="fa-solid fa-circle-info" style="color:var(--red);"></i> After checkout and payment verification, our team will <strong>manually create your server in Pterodactyl</strong> and publish the Panel URL, IP, and Port inside your Dashboard.
        </p>
        <button type="submit" class="btn btn-red btn-lg" style="width:100%;"><i class="fa-solid fa-bag-shopping"></i> Add to Cart</button>
      </form>

      <div class="card">
        <div class="card-img"><img src="{{ asset($plan->image ?: 'images/server-racks-dark.jpg') }}" alt="{{ $plan->name }}"></div>
        <div class="card-pad">
          <div style="font-family:var(--mono);font-size:0.72rem;color:var(--red);text-transform:uppercase;">Order Summary</div>
          <h3 style="font-family:var(--head);font-size:1.3rem;margin:0.25rem 0 0.75rem;">{{ $plan->name }}</h3>
          <ul class="plan-spec-list">
            <li><i class="fa-solid fa-microchip"></i> {{ $plan->cpu }}</li>
            <li><i class="fa-solid fa-memory"></i> {{ $plan->ram_gb }} GB RAM</li>
            <li><i class="fa-solid fa-hard-drive"></i> {{ $plan->storage_gb }} GB {{ $plan->storage_type }}</li>
          </ul>
          <div style="display:flex;justify-content:space-between;align-items:baseline;">
            <span style="font-size:0.88rem;color:var(--muted);">Total Due Today</span>
            <strong id="cfg-total" style="font-family:var(--head);font-size:1.8rem;color:var(--black);">₹{{ number_format($plan->price_monthly, 0) }}</strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
