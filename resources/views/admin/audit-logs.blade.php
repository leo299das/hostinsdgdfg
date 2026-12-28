@extends('layouts.portal')
@section('title', 'Audit Logs — Mine X Hosting')
@section('page_title', 'System Audit Logs')

@section('content')
<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Timestamp</th><th>User</th><th>Action</th><th>Target</th><th>Details</th><th>IP</th></tr></thead>
    <tbody>
      @forelse($logs as $log)
        <tr>
          <td class="mono" style="white-space:nowrap;">{{ $log->created_at->format('d M H:i') }}</td>
          <td>{{ $log->user->name ?? 'System' }}</td>
          <td><span class="badge">{{ $log->action }}</span></td>
          <td class="mono">{{ $log->target ?: '—' }}</td>
          <td style="font-size:0.82rem;color:var(--muted);">{{ $log->details ?: '—' }}</td>
          <td class="mono">{{ $log->ip_address ?: '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--subtle);padding:2rem;">No audit entries yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
