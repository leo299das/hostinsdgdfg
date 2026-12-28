@extends('layouts.app')
@section('title', 'Minecraft Hosting — Videos, Plans & Sizing | Mine X Hosting')

@section('content')
@php $comingSoon = \App\Models\Setting::getValue('coming_soon_mode', '1') === '1'; @endphp
<section class="page-head">
  <img src="{{ asset('images/hardware-macro.jpg') }}" alt="Minecraft server hardware" class="bg">
  <div class="scrim"></div>
  <div class="container">
    <span class="eyebrow">@if($comingSoon)<span class="pulse-red" style="margin-right:6px;"></span>COMING SOON · @endif Game Servers · Java &amp; Bedrock</span>
    <h1>Minecraft <span>Hosting.</span></h1>
    <p>High-clock AMD Performance and cost-effective Budget Minecraft nodes with Gen4 NVMe arrays, DDoS protection, and manual Pterodactyl setup.@if($comingSoon) Public ordering is <strong>coming soon</strong> — creators can apply for early access now!@endif</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:1.25rem;">
      <a href="#plans" class="btn btn-red">{{ $comingSoon ? 'Preview Coming Soon Plans' : 'Browse Server Plans' }}</a>
      <a href="{{ route('creators') }}" class="btn btn-outline-white"><i class="fa-solid fa-star"></i> Creator Engagement</a>
      <a href="#videos" class="btn btn-outline-white"><i class="fa-solid fa-play"></i> Watch Videos</a>
    </div>
  </div>
</section>

<section class="section section-dark" id="videos">
  <div class="container">
    <div class="sec-head-row reveal">
      <div>
        <span class="eyebrow">Official Trailers &amp; Updates</span>
        <h2 class="sec-title">Minecraft in motion.</h2>
        <p class="sec-desc">Click any video card to play instantly. All versions and updates are supported on Mine X Hosting nodes.</p>
      </div>
      <span class="badge badge-red">1.21+ READY</span>
    </div>

    <div class="grid-2">
      @foreach([
        ['id' => 'hX4itzvFxZo', 'tag' => 'OFFICIAL TRAILER', 'title' => 'Chase the Skies — Latest Update', 'desc' => 'Host the newest Minecraft worlds smoothly on high-clock AMD nodes.'],
        ['id' => 'NG-5L34HqOs', 'tag' => 'GAMEPLAY UPDATE', 'title' => 'The Garden Awakens &amp; Modern SMP', 'desc' => 'Ideal for survival communities, plugins, and Paper/Purpur cores.'],
        ['id' => 'Sq2vzQkzn9I', 'tag' => 'WORLD GEN', 'title' => 'Caves &amp; Cliffs Deep Exploration', 'desc' => 'Gen4 NVMe storage keeps tall chunk loading crisp and lag-free.'],
        ['id' => 'MmB9b5njVbA', 'tag' => 'CLASSIC', 'title' => 'Official Minecraft Trailer', 'desc' => 'Build, survive, and scale your community with DDoS protection.'],
      ] as $v)
        <div class="mc-video-card reveal" data-yt="{{ $v['id'] }}">
          <div class="mc-video-frame">
            <img src="https://i.ytimg.com/vi/{{ $v['id'] }}/hqdefault.jpg" alt="{{ strip_tags($v['title']) }}">
            <div class="mc-video-overlay">
              <button type="button" class="mc-play-btn" aria-label="Play {{ strip_tags($v['title']) }}"><i class="fa-solid fa-play"></i></button>
            </div>
          </div>
          <div style="padding:1.25rem 1.4rem;">
            <span class="badge badge-red" style="margin-bottom:0.5rem;">{{ $v['tag'] }}</span>
            <h3 style="font-family:var(--head);font-size:1.2rem;color:#fff;margin-bottom:0.3rem;">{!! $v['title'] !!}</h3>
            <p style="font-size:0.86rem;color:rgba(255,255,255,0.68);">{{ $v['desc'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section section-off" style="padding:2.75rem 0;">
  <div class="container" style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;">
    @foreach(['Paper 1.21.x','Purpur','Spigot','Forge','NeoForge','Fabric','Quilt','Bedrock Edition','GeyserMC Crossplay','Velocity Proxy'] as $sw)
      <span class="badge badge-black" style="padding:8px 14px;font-size:0.74rem;"><i class="fa-solid fa-check" style="color:var(--red);"></i> {{ $sw }}</span>
    @endforeach
  </div>
</section>

<section class="section" id="plans">
  <div class="container">
    <div class="sec-head-row reveal">
      <div><span class="eyebrow">Catalog</span><h2 class="sec-title">Select your tier.</h2></div>
      <div class="tabs">
        <button class="tab-btn active" data-tab-group="mc" data-tab-target="tab-budget">Minecraft Budget</button>
        <button class="tab-btn" data-tab-group="mc" data-tab-target="tab-amd" id="amd">AMD Performance</button>
      </div>
    </div>

    <div id="tab-budget" data-tab-panel="mc" class="grid-3">
      @foreach($budget?->plans ?? [] as $plan)
        <div class="plan-card {{ $plan->is_featured ? 'featured' : '' }} reveal">
          <div class="plan-top-img">
            <img src="{{ asset($plan->image ?: 'images/server-hall.jpg') }}" alt="{{ $plan->name }}">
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

    <div id="tab-amd" data-tab-panel="mc" class="grid-3" style="display:none;">
      @foreach($amd?->plans ?? [] as $plan)
        <div class="plan-card {{ $plan->is_featured ? 'featured' : '' }}">
          <div class="plan-top-img">
            <img src="{{ asset($plan->image ?: 'images/cpu-processor.jpg') }}" alt="{{ $plan->name }}">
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
