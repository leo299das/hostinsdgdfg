@extends('layouts.portal')
@section('title', 'Manage Services — Manual Pterodactyl Setup')
@section('page_title', 'Services · Manual Pterodactyl Provisioning')

@section('content')
<div style="display:flex;flex-direction:column;gap:1.25rem;">
  @forelse($services as $s)
    <div class="card card-pad">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-bottom:1rem;">
        <div>
          <strong style="font-family:var(--head);font-size:1.15rem;">{{ $s->name }}</strong>
          <div style="font-size:0.82rem;color:var(--subtle);">{{ $s->user->name }} ({{ $s->user->email }}) · {{ $s->plan->name ?? 'Plan' }} · {{ $s->location }}</div>
        </div>
        <span class="badge {{ $s->status === 'active' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($s->status) }}</span>
      </div>
      <form action="{{ route('admin.services.update', $s) }}" method="POST">
        @csrf
        <div class="grid-3">
          <div class="form-group"><label class="form-label">Status</label><select name="status" class="form-control">@foreach(['pending','active','suspended','cancelled'] as $st)<option value="{{ $st }}" @selected($s->status === $st)>{{ ucfirst($st) }}</option>@endforeach</select></div>
          <div class="form-group"><label class="form-label">Pterodactyl Panel URL</label><input type="text" name="panel_url" class="form-control" value="{{ $s->panel_url }}" placeholder="https://panel.minexhosting.com"></div>
          <div class="form-group"><label class="form-label">Panel Username</label><input type="text" name="panel_username" class="form-control" value="{{ $s->panel_username }}"></div>
        </div>
        <div class="grid-3">
          <div class="form-group"><label class="form-label">Server IP</label><input type="text" name="server_ip" class="form-control" value="{{ $s->server_ip }}"></div>
          <div class="form-group"><label class="form-label">Server Port</label><input type="text" name="server_port" class="form-control" value="{{ $s->server_port }}"></div>
          <div class="form-group"><label class="form-label">Next Due Date</label><input type="date" name="next_due_at" class="form-control" value="{{ $s->next_due_at?->toDateString() }}"></div>
        </div>
        <div class="form-group"><label class="form-label">Notes for Client</label><input type="text" name="admin_notes" class="form-control" value="{{ $s->admin_notes }}" placeholder="Optional setup notes..."></div>
        <button type="submit" class="btn btn-red btn-sm">Save Manual Details</button>
      </form>
    </div>
  @empty
    <div class="card card-pad" style="text-align:center;color:var(--subtle);">No client services yet.</div>
  @endforelse
</div>
@endsection
