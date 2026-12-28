@extends('layouts.portal')
@section('title', 'Ticket ' . $ticket->ticket_number)
@section('page_title', $ticket->ticket_number . ' — ' . $ticket->subject)

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-bottom:1.25rem;">
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <span class="badge badge-black">{{ strtoupper($ticket->department) }}</span>
    <span class="badge">{{ strtoupper($ticket->priority) }} PRIORITY</span>
    <span class="badge {{ $ticket->status === 'answered' ? 'badge-red' : '' }}">{{ strtoupper(str_replace('_',' ',$ticket->status)) }}</span>
  </div>
  @if($ticket->status !== 'closed')
    <form action="{{ route('tickets.close', $ticket) }}" method="POST">@csrf<button type="submit" class="btn btn-outline btn-sm">Close Ticket</button></form>
  @endif
</div>

@foreach($ticket->replies as $r)
  <div class="reply-box {{ $r->is_staff ? 'staff' : '' }}">
    <div class="reply-meta">
      <strong>{{ $r->user->name }} @if($r->is_staff)<span class="badge badge-red" style="margin-left:5px;">STAFF</span>@endif</strong>
      <span class="mono">{{ $r->created_at->format('d M Y, H:i') }}</span>
    </div>
    <div style="white-space:pre-line;color:var(--ink);font-size:0.93rem;">{{ $r->message }}</div>
    @if($r->attachment_path)
      <div style="margin-top:0.75rem;"><a href="{{ asset('storage/' . $r->attachment_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm"><i class="fa-solid fa-paperclip"></i> {{ $r->attachment_name ?: 'Attachment' }}</a></div>
    @endif
  </div>
@endforeach

@if($ticket->status !== 'closed')
  <form action="{{ route('tickets.reply', $ticket) }}" method="POST" enctype="multipart/form-data" class="card card-pad" style="margin-top:1.25rem;">
    @csrf
    <div class="form-group"><label class="form-label">Add Reply</label><textarea name="message" rows="4" class="form-control" required></textarea></div>
    <div class="form-group"><label class="form-label">Attachment (optional, max 5 MB)</label><input type="file" name="attachment" class="form-control" style="padding:7px;"></div>
    <button type="submit" class="btn btn-red">Send Reply</button>
  </form>
@endif
@endsection
