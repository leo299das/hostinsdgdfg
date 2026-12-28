@extends('layouts.portal')
@section('title', 'My Services — Mine X Hosting')
@section('page_title', 'My Services')

@section('content')
<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Server Name</th><th>Plan</th><th>Location</th><th>Cycle</th><th>Price</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse($services as $s)
        <tr>
          <td><strong>{{ $s->name }}</strong><div style="font-size:0.76rem;color:var(--subtle);">{{ $s->software_os }}</div></td>
          <td>{{ $s->plan->name ?? 'Plan' }}</td>
          <td>{{ $s->location }}</td>
          <td>{{ ucfirst($s->billing_cycle) }}</td>
          <td><strong>₹{{ number_format($s->price_recurring, 2) }}</strong></td>
          <td><span class="badge {{ $s->status === 'active' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($s->status) }}</span></td>
          <td><a href="{{ route('services.show', $s) }}" class="btn btn-outline btn-sm">Manage</a></td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;color:var(--subtle);padding:2rem;">No services yet. <a href="{{ route('minecraft') }}" style="color:var(--red);font-weight:600;">Order a server →</a></td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
