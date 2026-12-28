@extends('layouts.app')
@section('title', 'Coming Soon & Creator Engagement — Mine X Hosting')

@section('content')
<section class="page-head">
  <img src="{{ asset('images/it-support-team.jpg') }}" alt="Mine X Hosting Creator Engagement" class="bg">
  <div class="scrim"></div>
  <div class="container">
    <span class="eyebrow"><span class="pulse-red" style="margin-right:6px;"></span>Launching Soon · Pre-Launch Program</span>
    <h1>Coming Soon.<br><span>Creator Engagement Open.</span></h1>
    <p>Mine X Hosting isn't live for public ordering yet. Join our launch waitlist for early access, or apply to partner with us as a creator, streamer, or community owner before day one.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:1.35rem;">
      <a href="#apply" class="btn btn-red btn-lg"><i class="fa-solid fa-star"></i> Apply as a Creator</a>
      <a href="#waitlist" class="btn btn-outline-white btn-lg"><i class="fa-solid fa-bell"></i> Join Launch Waitlist</a>
    </div>
  </div>
</section>

<!-- Pre-Launch Status Strip -->
<section class="section section-off" style="padding:2rem 0;">
  <div class="container grid-4">
    <div class="stat-card red-top reveal" style="padding:1rem 1.2rem;">
      <small>Hosting Status</small>
      <strong style="font-size:1.35rem;color:var(--red);">COMING SOON</strong>
      <span class="mono" style="font-size:0.68rem;color:var(--subtle);">VPS &amp; nodes preparing</span>
    </div>
    <div class="stat-card reveal d-1" style="padding:1rem 1.2rem;">
      <small>Waitlist Members</small>
      <strong style="font-size:1.45rem;" data-count="{{ $waitlistCount }}" data-decimals="0">{{ $waitlistCount }}</strong>
      <span class="mono" style="font-size:0.68rem;color:var(--subtle);">Early access queue</span>
    </div>
    <div class="stat-card red-top reveal d-2" style="padding:1rem 1.2rem;">
      <small>Creator Applications</small>
      <strong style="font-size:1.45rem;" data-count="{{ $creatorCount }}" data-decimals="0">{{ $creatorCount }}</strong>
      <span class="mono" style="font-size:0.68rem;color:var(--subtle);">Partnerships reviewing</span>
    </div>
    <div class="stat-card reveal d-3" style="padding:1rem 1.2rem;">
      <small>Launch Perk</small>
      <strong style="font-size:1.35rem;">MINEX10</strong>
      <span class="mono" style="font-size:0.68rem;color:var(--subtle);">10% off launch coupon</span>
    </div>
  </div>
</section>

<!-- Creator Perks -->
<section class="section">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="eyebrow">Creator Engagement Program</span>
      <h2 class="sec-title">Grow your community with Mine X.</h2>
      <p class="sec-desc">We are onboarding YouTubers, Twitch/Kick streamers, SMP owners, Discord communities, and developers ahead of our official VPS &amp; Minecraft launch.</p>
    </div>

    <div class="grid-4">
      <div class="card card-pad reveal">
        <span class="badge badge-red" style="margin-bottom:0.85rem;">PERK 01</span>
        <h3 style="font-family:var(--head);font-size:1.12rem;margin-bottom:0.4rem;">Launch Test Servers</h3>
        <p style="font-size:0.88rem;color:var(--muted);">Get early hands-on access to Minecraft AMD Performance &amp; KVM nodes for SMPs, showcases, and stress tests.</p>
      </div>
      <div class="card card-pad reveal d-1">
        <span class="badge badge-black" style="margin-bottom:0.85rem;">PERK 02</span>
        <h3 style="font-family:var(--head);font-size:1.12rem;margin-bottom:0.4rem;">Custom Promo Codes</h3>
        <p style="font-size:0.88rem;color:var(--muted);">Receive a branded discount code for your audience (e.g., 10%–15% off) tracked inside our billing system.</p>
      </div>
      <div class="card card-pad reveal d-2">
        <span class="badge badge-red" style="margin-bottom:0.85rem;">PERK 03</span>
        <h3 style="font-family:var(--head);font-size:1.12rem;margin-bottom:0.4rem;">Direct Staff Support</h3>
        <p style="font-size:0.88rem;color:var(--muted);">Priority Discord &amp; ticket escalation with our engineers for plugin tuning, events, and DDoS readiness.</p>
      </div>
      <div class="card card-pad reveal d-3">
        <span class="badge badge-black" style="margin-bottom:0.85rem;">PERK 04</span>
        <h3 style="font-family:var(--head);font-size:1.12rem;margin-bottom:0.4rem;">Co-Marketing &amp; Events</h3>
        <p style="font-size:0.88rem;color:var(--muted);">Featured placement on our Minecraft showcase, giveaways, and sponsored tournament collaborations.</p>
      </div>
    </div>
  </div>
</section>

<!-- Waitlist + Creator Application Forms -->
<section class="section section-off" id="apply">
  <div class="container split-layout split-layout-config">
    <!-- Creator Application Form -->
    <form action="{{ route('creators.apply') }}" method="POST" class="card card-pad reveal">
      @csrf
      <span class="badge badge-red" style="margin-bottom:0.75rem;">CREATOR APPLICATION</span>
      <h2 style="font-family:var(--head);font-size:1.5rem;margin-bottom:0.35rem;">Apply for Creator Engagement</h2>
      <p style="color:var(--muted);font-size:0.9rem;margin-bottom:1.25rem;">Tell us about your channel or community. We review applications before public launch.</p>

      <div class="grid-2">
        <div class="form-group"><label class="form-label">Name / Creator Alias</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="e.g. AryanPlays"></div>
        <div class="form-group"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}" placeholder="you@example.com"></div>
      </div>

      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Primary Platform</label>
          <select name="platform" class="form-control" required>
            @foreach(['YouTube','Twitch','Instagram','Kick','Discord','Other'] as $plat)
              <option value="{{ $plat }}" @selected(old('platform') === $plat)>{{ $plat }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group"><label class="form-label">Discord Username</label><input type="text" name="discord_tag" class="form-control" value="{{ old('discord_tag') }}" placeholder="e.g. username"></div>
      </div>

      <div class="form-group"><label class="form-label">Channel / Community URL</label><input type="url" name="channel_url" class="form-control" required value="{{ old('channel_url') }}" placeholder="https://youtube.com/@yourchannel"></div>

      <div class="grid-3">
        <div class="form-group"><label class="form-label">Subscribers / Members</label><input type="number" name="followers_count" min="0" class="form-control" required value="{{ old('followers_count') }}" placeholder="5000"></div>
        <div class="form-group"><label class="form-label">Avg Views (optional)</label><input type="number" name="avg_views" min="0" class="form-control" value="{{ old('avg_views') }}" placeholder="1500"></div>
        <div class="form-group"><label class="form-label">Content Type</label><input type="text" name="content_type" class="form-control" value="{{ old('content_type') }}" placeholder="SMP, PvP, Mods"></div>
      </div>

      <div class="form-group"><label class="form-label">Collaboration Pitch</label><textarea name="pitch" rows="3" class="form-control" placeholder="Tell us about your upcoming Minecraft series, event, or community plans...">{{ old('pitch') }}</textarea></div>

      <button type="submit" class="btn btn-red btn-lg" style="width:100%;"><i class="fa-solid fa-paper-plane"></i> Submit Creator Application</button>
    </form>

    <!-- Early Access Waitlist Card -->
    <div id="waitlist" class="card card-pad reveal d-1" style="border-top:4px solid var(--black);background:var(--black);color:#fff;">
      <span class="badge badge-red" style="margin-bottom:0.75rem;">COMING SOON WAITLIST</span>
      <h3 style="font-family:var(--head);font-size:1.35rem;color:#fff;margin-bottom:0.45rem;">Be first when we launch.</h3>
      <p style="font-size:0.88rem;color:rgba(255,255,255,0.72);margin-bottom:1.25rem;">Public ordering opens as soon as our VPS infrastructure finishes final testing. Drop your email for launch-day alerts and early-bird discounts.</p>

      <form action="{{ route('waitlist.join') }}" method="POST">
        @csrf
        <div class="form-group">
          <label class="form-label" style="color:rgba(255,255,255,0.88);">Email Address</label>
          <input type="email" name="email" class="form-control" required placeholder="you@example.com">
        </div>
        <div class="form-group">
          <label class="form-label" style="color:rgba(255,255,255,0.88);">Discord Username (optional)</label>
          <input type="text" name="discord_tag" class="form-control" placeholder="e.g. player123">
        </div>
        <div class="form-group">
          <label class="form-label" style="color:rgba(255,255,255,0.88);">Interested In</label>
          <select name="interest" class="form-control">
            <option>Minecraft Budget</option>
            <option>Minecraft AMD Performance</option>
            <option>KVM Cloud VPS</option>
            <option>Creator Engagement</option>
          </select>
        </div>
        <button type="submit" class="btn btn-red" style="width:100%;"><i class="fa-solid fa-bell"></i> Notify Me at Launch</button>
      </form>

      <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid rgba(255,255,255,0.14);text-align:center;">
        <a href="https://discord.gg/arsJRs8GpW" target="_blank" rel="noopener noreferrer" class="btn btn-outline-white btn-sm" style="width:100%;"><i class="fa-brands fa-discord"></i> Join Discord Community</a>
      </div>
    </div>
  </div>
</section>
@endsection
