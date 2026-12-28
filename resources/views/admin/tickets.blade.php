@extends('layouts.portal')
@section('title', 'All Support Tickets — Mine X Hosting')
@section('page_title', 'All Client Tickets')

@section('content')
<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Ticket</th><th>Client</th><th>Subject</th><th>Dept</th><th>Priority</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse($tickets as $t)
        <tr>
          <td class="mono"><strong>{{ $t->ticket_number }}</strong></td>
          <td>{{ $t->user->name }}</td>
          <td>{{ $t->subject }}</td>
          <td>{{ $t->department }}</td>
          <td><span class="badge">{{ strtoupper($t->priority) }}</span></td>
          <td><span class="badge {{ $t->status === 'answered' ? 'badge-red' : ($t->status === 'closed' ? 'badge-black' : '') }}">{{ strtoupper(str_replace('_',' ',$t->status)) }}</span></td>
          <td><a href="{{ route('tickets.show', $t) }}" class="btn btn-outline btn-sm">Reply</a></td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;color:var(--subtle);padding:2rem;">No tickets yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
