@extends('layouts.portal')
@section('title', $service->name . ' — Mine X Hosting')
@section('page_title', 'Service Details')

@section('content')
<div class="grid-2" style="align-items:start;">
  <div class="card card-pad">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:8px;">
      <h2 style="font-family:var(--head);">{{ $service->name }}</h2>
      <span class="badge {{ $service->status === 'active' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($service->status) }}</span>
    </div>
    <ul class="plan-spec-list" style="margin:0;border-bottom:none;">
      <li><i class="fa-solid fa-box"></i> Plan: <strong>{{ $service->plan->name ?? 'N/A' }}</strong></li>
      <li><i class="fa-solid fa-location-dot"></i> Location: {{ $service->location }}</li>
      <li><i class="fa-solid fa-compact-disc"></i> Software / OS: {{ $service->software_os }}</li>
      <li><i class="fa-solid fa-rotate"></i> Billing Cycle: {{ ucfirst($service->billing_cycle) }} (₹{{ number_format($service->price_recurring, 2) }})</li>
      <li><i class="fa-solid fa-calendar"></i> Next Due: {{ $service->next_due_at?->format('d M Y') ?? 'Pending Activation' }}</li>
    </ul>
  </div>

  <div class="card card-pad" style="border-top:3px solid var(--red);">
    <span class="badge badge-outline-red" style="margin-bottom:0.7rem;">MANUAL PTERODACTYL ACCESS</span>
    <h3 style="font-family:var(--head);margin-bottom:0.75rem;">Connection &amp; Panel Credentials</h3>
    @if($service->panel_url || $service->server_ip)
      <ul class="plan-spec-list" style="margin:0 0 1rem;border-bottom:none;">
        <li><i class="fa-solid fa-link"></i> Panel URL: @if($service->panel_url)<a href="{{ $service->panel_url }}" target="_blank" rel="noopener noreferrer" style="color:var(--red);font-weight:600;">{{ $service->panel_url }}</a>@else — @endif</li>
        <li><i class="fa-solid fa-user"></i> Username: <span class="mono">{{ $service->panel_username ?: '—' }}</span></li>
        <li><i class="fa-solid fa-network-wired"></i> Server IP: <span class="mono">{{ $service->server_ip ?: '—' }}</span></li>
        <li><i class="fa-solid fa-plug"></i> Port: <span class="mono">{{ $service->server_port ?: '—' }}</span></li>
      </ul>
      @if($service->admin_notes)
        <div style="background:var(--off);border:1px solid var(--line);padding:10px 12px;border-radius:6px;font-size:0.86rem;color:var(--muted);"><strong>Staff Notes:</strong> {{ $service->admin_notes }}</div>
      @endif
    @else
      <p style="font-size:0.9rem;color:var(--muted);margin-bottom:1rem;">Your server is queued for manual setup in Pterodactyl. Once our team approves your invoice and creates the server, your Panel URL, IP, and Port will appear here.</p>
    @endif
    <a href="{{ route('tickets.create', ['subject' => 'Support for ' . $service->name]) }}" class="btn btn-black btn-sm" style="margin-top:0.75rem;"><i class="fa-solid fa-headset"></i> Open Ticket About This Server</a>
  </div>
</div>
@endsection
