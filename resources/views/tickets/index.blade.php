@extends('layouts.portal')
@section('title', 'Support Tickets — Mine X Hosting')
@section('page_title', 'Support Tickets')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.25rem;">
  <p style="color:var(--muted);font-size:0.9rem;">Track technical, billing, sales, and 7-hour refund inquiries.</p>
  <a href="{{ route('tickets.create') }}" class="btn btn-red btn-sm"><i class="fa-solid fa-plus"></i> Open New Ticket</a>
</div>
<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Ticket #</th><th>Subject</th><th>Dept</th><th>Priority</th><th>Status</th><th>Updated</th><th></th></tr></thead>
    <tbody>
      @forelse($tickets as $t)
        <tr>
          <td class="mono"><strong>{{ $t->ticket_number }}</strong></td>
          <td>{{ $t->subject }}</td>
          <td>{{ $t->department }}</td>
          <td><span class="badge">{{ strtoupper($t->priority) }}</span></td>
          <td><span class="badge {{ $t->status === 'answered' ? 'badge-red' : ($t->status === 'closed' ? 'badge-black' : '') }}">{{ strtoupper(str_replace('_',' ',$t->status)) }}</span></td>
          <td>{{ $t->last_reply_at?->diffForHumans() ?? '—' }}</td>
          <td><a href="{{ route('tickets.show', $t) }}" class="btn btn-outline btn-sm">Open</a></td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;color:var(--subtle);padding:2rem;">No tickets opened yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
