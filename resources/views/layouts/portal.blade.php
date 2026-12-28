<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="google-site-verification" content="w8bHocTXlJ2Hr2wvFvVbaHQNxNkLVBpgo9Ao3yaDVtA" />
  <title>@yield('title', 'Client Portal — Mine X Hosting')</title>
  <link rel="icon" type="image/png" href="{{ asset('images/minex-logo.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/minex.css') }}?v=4">
</head>
<body>
  <div class="portal-wrap">
    <aside class="portal-side" id="portal-side">
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/minex-logo.png') }}" alt="Mine X Hosting">
            <span class="brand-text"><strong style="color:#fff;">MINE <span>X</span></strong><small style="color:rgba(255,255,255,0.48);">Client Portal</small></span>
          </a>
          <button id="portal-menu-close" class="hamburger" style="background:transparent;color:#fff;border-color:rgba(255,255,255,0.2);"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <nav class="portal-nav">
          <div class="portal-nav-label">Client Area</div>
          <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge"></i> Overview</a>
          <a href="{{ route('dashboard.services') }}" class="{{ request()->routeIs('dashboard.services', 'services.show') ? 'active' : '' }}"><i class="fa-solid fa-server"></i> My Services</a>
          <a href="{{ route('dashboard.invoices') }}" class="{{ request()->routeIs('dashboard.invoices', 'invoices.show') ? 'active' : '' }}"><i class="fa-solid fa-file-invoice"></i> Invoices</a>
          <a href="{{ route('dashboard.wallet') }}" class="{{ request()->routeIs('dashboard.wallet') ? 'active' : '' }}"><i class="fa-solid fa-wallet"></i> Wallet (₹{{ number_format(auth()->user()->wallet_balance, 0) }})</a>
          <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}"><i class="fa-solid fa-ticket"></i> Support Tickets</a>
          <a href="{{ route('dashboard.profile') }}" class="{{ request()->routeIs('dashboard.profile') ? 'active' : '' }}"><i class="fa-solid fa-user"></i> Profile</a>

          <div class="portal-nav-label">Storefront</div>
          <a href="{{ route('minecraft') }}"><i class="fa-solid fa-cubes"></i> Order Minecraft</a>
          <a href="{{ route('vps') }}"><i class="fa-solid fa-hard-drive"></i> Order KVM VPS</a>
          <a href="{{ route('cart.index') }}"><i class="fa-solid fa-bag-shopping"></i> Cart ({{ count(session('mx_cart', [])) }})</a>

          @if(auth()->user()->canAccessAdmin())
            <div class="portal-nav-label">Role: {{ strtoupper(str_replace('_',' ', auth()->user()->role)) }}</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-shield-halved"></i> Admin Overview</a>
            @if(auth()->user()->canManageFinance())
              <a href="{{ route('admin.kharchify') }}" class="{{ request()->routeIs('admin.kharchify*') ? 'active' : '' }}"><i class="fa-solid fa-wallet"></i> Kharchify Budget</a>
              <a href="{{ route('admin.invoices') }}" class="{{ request()->routeIs('admin.invoices') ? 'active' : '' }}"><i class="fa-solid fa-receipt"></i> Manage Invoices</a>
              <a href="{{ route('admin.coupons') }}" class="{{ request()->routeIs('admin.coupons') ? 'active' : '' }}"><i class="fa-solid fa-percent"></i> Promo Codes</a>
            @endif
            @if(auth()->user()->canManageSupport())
              <a href="{{ route('admin.services') }}" class="{{ request()->routeIs('admin.services') ? 'active' : '' }}"><i class="fa-solid fa-sliders"></i> Manage Services</a>
              <a href="{{ route('admin.tickets') }}" class="{{ request()->routeIs('admin.tickets') ? 'active' : '' }}"><i class="fa-solid fa-headset"></i> All Tickets</a>
              <a href="{{ route('admin.creators') }}" class="{{ request()->routeIs('admin.creators') ? 'active' : '' }}"><i class="fa-solid fa-star"></i> Creators &amp; Waitlist</a>
            @endif
            @if(auth()->user()->role === 'super_admin')
              <a href="{{ route('admin.plans') }}" class="{{ request()->routeIs('admin.plans') ? 'active' : '' }}"><i class="fa-solid fa-tags"></i> Manage Plans</a>
              <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i class="fa-solid fa-users-gear"></i> Users &amp; Roles</a>
              <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}"><i class="fa-solid fa-gear"></i> FamPay &amp; Settings</a>
              <a href="{{ route('admin.audit') }}" class="{{ request()->routeIs('admin.audit') ? 'active' : '' }}"><i class="fa-solid fa-clock-rotate-left"></i> Audit Logs</a>
            @endif
          @endif
        </nav>
      </div>

      <div style="padding-top:1rem;border-top:1px solid rgba(255,255,255,0.12);">
        <div style="font-size:0.82rem;color:#fff;font-weight:600;">{{ auth()->user()->name }}</div>
        <div style="font-size:0.74rem;color:rgba(255,255,255,0.5);margin-bottom:0.8rem;">{{ auth()->user()->email }}</div>
        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn btn-outline-white btn-sm" style="width:100%;"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</button></form>
      </div>
    </aside>

    <div class="portal-main">
      <div class="portal-top">
        <div style="display:flex;align-items:center;gap:12px;">
          <button id="portal-menu-open" class="hamburger" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
          <strong style="font-family:var(--head);font-size:1.05rem;color:var(--black);">@yield('page_title', 'Dashboard')</strong>
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
          <a href="{{ route('tickets.create') }}" class="btn btn-outline btn-sm hide-sm"><i class="fa-solid fa-plus"></i> New Ticket</a>
          <a href="{{ route('minecraft') }}" class="btn btn-red btn-sm"><i class="fa-solid fa-cart-plus"></i> Order Server</a>
        </div>
      </div>

      <div class="portal-content">
        @if(session('success'))<div class="alert alert-ok"><span><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</span></div>@endif
        @if(session('error'))<div class="alert alert-err"><span><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</span></div>@endif
        @if($errors->any())
          <div class="alert alert-err"><div><strong>Please check the form:</strong><ul style="margin-left:1.1rem;margin-top:4px;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div></div>
        @endif
        @yield('content')
      </div>
    </div>
  </div>
  @include('partials.xylee')
  <script src="{{ asset('js/minex.js') }}?v=4"></script>
  @stack('scripts')
</body>
</html>
