<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="google-site-verification" content="w8bHocTXlJ2Hr2wvFvVbaHQNxNkLVBpgo9Ao3yaDVtA" />
  <title>@yield('title', 'Mine X Hosting — Enterprise Minecraft & KVM VPS Hosting')</title>
  <meta name="description" content="@yield('meta_description', 'Mine X Hosting delivers reliable Minecraft Budget, AMD Performance, and KVM Cloud VPS infrastructure with DDoS protection, e-commerce ordering, and 24/7 ticket support.')">
  <meta name="keywords" content="Mine X Hosting, Minecraft hosting India, cheap Minecraft server, AMD Minecraft hosting, KVM VPS India, DDoS protected hosting, Pterodactyl hosting, minexhosting">
  <meta name="robots" content="@yield('meta_robots', 'index, follow')">
  <link rel="canonical" href="@yield('canonical', url()->current())">
  <meta property="og:site_name" content="Mine X Hosting">
  <meta property="og:type" content="website">
  <meta property="og:title" content="@yield('title', 'Mine X Hosting — Enterprise Minecraft & KVM VPS Hosting')">
  <meta property="og:description" content="@yield('meta_description', 'Mine X Hosting delivers reliable Minecraft Budget, AMD Performance, and KVM Cloud VPS infrastructure with DDoS protection and 24/7 support.')">
  <meta property="og:url" content="@yield('canonical', url()->current())">
  <meta property="og:image" content="{{ asset('images/minex-logo.png') }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('title', 'Mine X Hosting — Enterprise Minecraft & KVM VPS Hosting')">
  <meta name="twitter:description" content="@yield('meta_description', 'Reliable Minecraft & KVM Cloud VPS hosting by Mine X Hosting.')">
  <meta name="twitter:image" content="{{ asset('images/minex-logo.png') }}">
  <meta name="theme-color" content="#cc0000">
  <script type="application/ld+json">
  {!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Mine X Hosting',
    'url' => 'https://www.minexhosting.com',
    'logo' => asset('images/minex-logo.png'),
    'sameAs' => ['https://discord.gg/arsJRs8GpW'],
  ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
  </script>
  <link rel="icon" type="image/png" href="{{ asset('images/minex-logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" onload="this.onload=null;this.rel='stylesheet'">
  <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  </noscript>
  <link rel="stylesheet" href="{{ asset('css/minex.css') }}?v=5">
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9324220357169357" crossorigin="anonymous"></script>
</head>
<body>
  <div id="mx-progress" aria-hidden="true"></div>
  @php
    $cartCount = count(session('mx_cart', []));
    $comingSoon = \App\Models\Setting::getValue('coming_soon_mode', '1') === '1';
    $annActive = \App\Models\Setting::getValue('announcement_active', '0') === '1';
    $annText = \App\Models\Setting::getValue('announcement_text', '');
  @endphp
  @if(($annActive && $annText !== '') || $comingSoon)
    <div style="background:var(--red);color:#fff;text-align:center;padding:8px 1rem;font-size:0.82rem;font-weight:600;letter-spacing:0.01em;">
      <i class="fa-solid fa-bullhorn" style="margin-right:6px;"></i> {{ $annText !== '' ? $annText : 'COMING SOON — Mine X Hosting is launching shortly!' }}
      @if($comingSoon)<a href="{{ route('creators') }}" style="color:#fff;text-decoration:underline;margin-left:8px;white-space:nowrap;">Join Creator Engagement →</a>@endif
    </div>
  @endif

  <header class="navbar">
    <div class="container nav-inner">
      <a href="{{ route('home') }}" class="brand">
        <img src="{{ asset('images/minex-logo.webp') }}" alt="Mine X Hosting" width="42" height="42" decoding="async">
        <span class="brand-text"><strong>MINE <span>X</span> HOSTING</strong><small>Cloud Infrastructure</small></span>
      </a>

      <ul class="nav-links">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('minecraft') }}" class="{{ request()->routeIs('minecraft') ? 'active' : '' }}">Minecraft</a></li>
        <li><a href="{{ route('vps') }}" class="{{ request()->routeIs('vps') ? 'active' : '' }}">KVM VPS</a></li>
        <li><a href="{{ route('creators') }}" class="{{ request()->routeIs('creators') ? 'active' : '' }}">Creators</a></li>
        <li><a href="{{ route('infrastructure') }}" class="{{ request()->routeIs('infrastructure') ? 'active' : '' }}">Infrastructure</a></li>
        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('refund') }}" class="{{ request()->routeIs('refund') ? 'active' : '' }}">Terms &amp; Refund</a></li>
        <li><a href="{{ route('support') }}" class="{{ request()->routeIs('support') ? 'active' : '' }}">Support</a></li>
      </ul>

      <div class="nav-actions">
        <a href="{{ route('cart.index') }}" class="cart-link" title="Order Cart">
          <i class="fa-solid fa-bag-shopping"></i>
          @if($cartCount > 0)<span class="cart-count">{{ $cartCount }}</span>@endif
        </a>
        @auth
          @if(auth()->user()->canAccessAdmin())
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline btn-sm hide-sm">Admin</a>
          @endif
          <a href="{{ route('dashboard') }}" class="btn btn-red btn-sm hide-sm"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        @else
          <a href="{{ route('login') }}" class="btn btn-outline btn-sm hide-sm">Log In</a>
          <a href="{{ route('register') }}" class="btn btn-red btn-sm hide-sm">Sign Up</a>
        @endauth
        <button id="menu-open" class="hamburger" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
      </div>
    </div>
  </header>

  <div id="mobile-drawer" class="mobile-drawer">
    <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:1rem;border-bottom:1px solid var(--line);margin-bottom:0.5rem;">
      <a href="{{ route('home') }}" class="brand"><img src="{{ asset('images/minex-logo.webp') }}" alt="Mine X" width="42" height="42" decoding="async"><span class="brand-text"><strong>MINE <span>X</span> HOSTING</strong></span></a>
      <button id="menu-close" class="hamburger" style="display:inline-flex;" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <a href="{{ route('home') }}" class="m-item">Home <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('minecraft') }}" class="m-item">Minecraft Hosting <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('vps') }}" class="m-item">KVM Cloud VPS <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('creators') }}" class="m-item">Creator Engagement <span class="badge badge-red">COMING SOON</span></a>
    <a href="{{ route('infrastructure') }}" class="m-item">Infrastructure <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('about') }}" class="m-item">About <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('refund') }}" class="m-item">Terms &amp; Refund Policy <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('support') }}" class="m-item">Support <i class="fa-solid fa-chevron-right"></i></a>
    <a href="{{ route('cart.index') }}" class="m-item">Order Cart ({{ $cartCount }}) <i class="fa-solid fa-bag-shopping"></i></a>
    @auth
      <a href="{{ route('dashboard') }}" class="btn btn-red" style="margin-top:0.75rem;">Client Dashboard</a>
      @if(auth()->user()->canAccessAdmin())<a href="{{ route('admin.dashboard') }}" class="btn btn-black">Admin Panel</a>@endif
    @else
      <a href="{{ route('login') }}" class="btn btn-outline" style="margin-top:0.75rem;">Log In</a>
      <a href="{{ route('register') }}" class="btn btn-red">Create Account</a>
    @endauth
  </div>

  @if(session('success'))
    <div class="container" style="padding-top:1.25rem;"><div class="alert alert-ok"><span><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</span></div></div>
  @endif
  @if(session('error'))
    <div class="container" style="padding-top:1.25rem;"><div class="alert alert-err"><span><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</span></div></div>
  @endif

  <main>@yield('content')</main>

  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/minex-logo.webp') }}" alt="Mine X Hosting" width="42" height="42" decoding="async">
            <span class="brand-text"><strong style="color:#fff;">MINE <span>X</span> HOSTING</strong><small style="color:rgba(255,255,255,0.5);">Cloud Infrastructure</small></span>
          </a>
          <p style="color:rgba(255,255,255,0.62);font-size:0.88rem;margin-top:1rem;max-width:300px;">Enterprise-grade Minecraft &amp; KVM Cloud VPS hosting backed by manual Pterodactyl provisioning, automated billing, and 24/7 ticket support.</p>
        </div>
        <div><h2 class="footer-h">Products</h2><ul><li><a href="{{ route('minecraft') }}">Minecraft Budget</a></li><li><a href="{{ route('minecraft') }}#amd">AMD Performance</a></li><li><a href="{{ route('vps') }}">KVM Cloud VPS</a></li><li><a href="{{ route('cart.index') }}">Order Cart</a></li></ul></div>
        <div><h2 class="footer-h">Client Area</h2><ul><li><a href="{{ route('dashboard') }}">Dashboard</a></li><li><a href="{{ route('dashboard.services') }}">My Services</a></li><li><a href="{{ route('dashboard.invoices') }}">Invoices</a></li><li><a href="{{ route('tickets.index') }}">Support Tickets</a></li></ul></div>
        <div><h2 class="footer-h">Company</h2><ul><li><a href="{{ route('creators') }}">Creator Engagement</a></li><li><a href="{{ route('infrastructure') }}">Infrastructure</a></li><li><a href="{{ route('about') }}">About Us</a></li><li><a href="{{ route('refund') }}">Terms &amp; Refund</a></li><li><a href="https://discord.gg/arsJRs8GpW" target="_blank" rel="noopener noreferrer">Discord Community</a></li></ul></div>
      </div>
      <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} Mine X Hosting. All rights reserved. Minecraft is a trademark of Mojang AB.</span>
        <span class="badge badge-red">{{ $comingSoon ? 'COMING SOON · PRE-LAUNCH' : '99.9% Target Uptime SLA' }}</span>
      </div>
    </div>
  </footer>
  @include('partials.xylee')
  <script src="{{ asset('js/minex.js') }}?v=5" defer></script>
</body>
</html>
