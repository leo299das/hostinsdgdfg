@extends('layouts.portal')
@section('title', 'Client Dashboard — Mine X Hosting')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="grid-4" style="margin-bottom:1.5rem;">
  <div class="stat-card"><small>Active Servers</small><strong>{{ $stats['active_services'] }}</strong></div>
  <div class="stat-card red-top"><small>Pending Setup</small><strong>{{ $stats['pending_services'] }}</strong></div>
  <div class="stat-card"><small>Unpaid Invoices</small><strong>{{ $stats['unpaid_invoices'] }}</strong></div>
  <div class="stat-card red-top"><small>Open Tickets</small><strong>{{ $stats['open_tickets'] }}</strong></div>
</div>

<div class="grid-2" style="align-items:start;">
  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
      <h2 style="font-family:var(--head);font-size:1.1rem;">My Services</h2>
      <a href="{{ route('dashboard.services') }}" style="color:var(--red);font-size:0.82rem;font-weight:600;">View all →</a>
    </div>
    <div class="table-wrap">
      <table class="mx-table">
        <thead><tr><th>Server</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse($services as $s)
            <tr>
              <td><strong>{{ $s->name }}</strong><div style="font-size:0.76rem;color:var(--subtle);">{{ $s->plan->name ?? 'Plan' }}</div></td>
              <td><span class="badge {{ $s->status === 'active' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($s->status) }}</span></td>
              <td><a href="{{ route('services.show', $s) }}" class="btn btn-outline btn-sm">Details</a></td>
            </tr>
          @empty
            <tr><td colspan="3" style="text-align:center;color:var(--subtle);padding:1.5rem;">No servers yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
      <h2 style="font-family:var(--head);font-size:1.1rem;">Recent Invoices</h2>
      <a href="{{ route('dashboard.invoices') }}" style="color:var(--red);font-size:0.82rem;font-weight:600;">View all →</a>
    </div>
    <div class="table-wrap">
      <table class="mx-table">
        <thead><tr><th>Invoice</th><th>Amount</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse($invoices as $inv)
            <tr>
              <td class="mono"><strong>{{ $inv->invoice_number }}</strong></td>
              <td>₹{{ number_format($inv->amount, 0) }}</td>
              <td><span class="badge {{ $inv->status === 'paid' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($inv->status) }}</span></td>
              <td><a href="{{ route('invoices.show', $inv) }}" class="btn btn-outline btn-sm">View</a></td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--subtle);padding:1.5rem;">No invoices yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<div style="margin-top:1.5rem;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
    <h2 style="font-family:var(--head);font-size:1.1rem;">Recent Tickets</h2>
    <a href="{{ route('tickets.create') }}" class="btn btn-red btn-sm"><i class="fa-solid fa-plus"></i> New Ticket</a>
  </div>
  <div class="table-wrap">
    <table class="mx-table">
      <thead><tr><th>Subject</th><th>Dept</th><th>Status</th><th></th></tr></thead>
      <tbody>
        @forelse($tickets as $t)
          <tr>
            <td><strong>{{ $t->subject }}</strong></td>
            <td>{{ $t->department }}</td>
            <td><span class="badge {{ $t->status === 'answered' ? 'badge-red' : '' }}">{{ strtoupper(str_replace('_',' ',$t->status)) }}</span></td>
            <td><a href="{{ route('tickets.show', $t) }}" class="btn btn-outline btn-sm">Open</a></td>
          </tr>
        @empty
          <tr><td colspan="4" style="text-align:center;color:var(--subtle);padding:1.5rem;">No tickets yet.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
