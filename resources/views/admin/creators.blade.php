@extends('layouts.portal')
@section('title', 'Creator Engagement & Waitlist — Mine X Hosting')
@section('page_title', 'Creator Engagement & Waitlist')

@section('content')
<div class="grid-4" style="margin-bottom:1.5rem;">
  <div class="stat-card red-top"><small>Total Applications</small><strong>{{ $applications->count() }}</strong></div>
  <div class="stat-card"><small>Pending Review</small><strong>{{ $applications->where('status', 'pending')->count() }}</strong></div>
  <div class="stat-card"><small>Approved Partners</small><strong>{{ $applications->where('status', 'approved')->count() }}</strong></div>
  <div class="stat-card red-top"><small>Waitlist Signups</small><strong>{{ $waitlist->count() }}</strong></div>
</div>

<h2 style="font-family:var(--head);font-size:1.15rem;margin-bottom:0.75rem;">Creator Applications</h2>
<div class="table-wrap" style="margin-bottom:1.75rem;">
  <table class="mx-table">
    <thead><tr><th>Creator</th><th>Platform</th><th>Channel</th><th>Reach</th><th>Pitch</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      @forelse($applications as $a)
        <tr>
          <td><strong>{{ $a->name }}</strong><div style="font-size:0.76rem;color:var(--subtle);">{{ $a->email }} @if($a->discord_tag)· {{ $a->discord_tag }}@endif</div></td>
          <td><span class="badge">{{ $a->platform }}</span></td>
          <td><a href="{{ $a->channel_url }}" target="_blank" rel="noopener noreferrer" style="color:var(--red);font-weight:600;">Visit →</a></td>
          <td class="mono">{{ number_format($a->followers_count) }}<div style="font-size:0.7rem;color:var(--subtle);">~{{ number_format($a->avg_views) }} views</div></td>
          <td style="font-size:0.82rem;color:var(--muted);max-width:240px;">{{ $a->pitch ?: '—' }}</td>
          <td><span class="badge {{ $a->status === 'approved' ? 'badge-black' : ($a->status === 'declined' ? 'badge-red' : 'badge-outline-red') }}">{{ strtoupper($a->status) }}</span></td>
          <td>
            <form action="{{ route('admin.creators.status', $a) }}" method="POST" style="display:flex;gap:6px;flex-wrap:wrap;">
              @csrf
              <select name="status" class="form-control" style="padding:5px 8px;width:auto;">
                @foreach(['pending','approved','declined'] as $st)<option value="{{ $st }}" @selected($a->status === $st)>{{ ucfirst($st) }}</option>@endforeach
              </select>
              <button type="submit" class="btn btn-black btn-sm">Save</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;color:var(--subtle);padding:2rem;">No creator applications yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<h2 style="font-family:var(--head);font-size:1.15rem;margin-bottom:0.75rem;">Launch Waitlist Subscribers</h2>
<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Email</th><th>Discord</th><th>Interest</th><th>Joined</th></tr></thead>
    <tbody>
      @forelse($waitlist as $w)
        <tr>
          <td><strong>{{ $w->email }}</strong></td>
          <td class="mono">{{ $w->discord_tag ?: '—' }}</td>
          <td><span class="badge">{{ $w->interest }}</span></td>
          <td class="mono">{{ $w->created_at->format('d M Y H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="4" style="text-align:center;color:var(--subtle);padding:2rem;">No waitlist signups yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
