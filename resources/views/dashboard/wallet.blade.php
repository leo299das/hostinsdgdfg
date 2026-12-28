@extends('layouts.portal')
@section('title', 'Wallet — Mine X Hosting')
@section('page_title', 'My Wallet')

@section('content')
<div class="grid-2" style="align-items:start;margin-bottom:1.5rem;">
  <div class="card card-pad" style="border-top:3px solid var(--red);">
    <small class="mono" style="color:var(--subtle);text-transform:uppercase;">Available Credit</small>
    <strong style="display:block;font-family:var(--head);font-size:2.4rem;color:var(--black);margin:0.25rem 0 0.75rem;">₹{{ number_format($user->wallet_balance, 2) }}</strong>
    <p style="font-size:0.86rem;color:var(--muted);">Use your Mine X Wallet for instant invoice payments without waiting for manual verification.</p>
  </div>

  <form action="{{ route('dashboard.wallet.topup') }}" method="POST" class="card card-pad">
    @csrf
    <h3 style="font-family:var(--head);font-size:1.15rem;margin-bottom:0.75rem;">Add Funds via FamPay / UPI</h3>
    <div class="form-group"><label class="form-label">Amount (INR, min ₹10)</label><input type="number" name="amount" min="10" max="50000" step="1" class="form-control" required placeholder="e.g. 500"></div>
    <button type="submit" class="btn btn-red" style="width:100%;">Generate Top-Up Invoice</button>
  </form>
</div>

<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Date</th><th>Description</th><th>Reference</th><th>Type</th><th>Amount</th></tr></thead>
    <tbody>
      @forelse($transactions as $tx)
        <tr>
          <td class="mono">{{ $tx->created_at->format('d M Y H:i') }}</td>
          <td>{{ $tx->description }}</td>
          <td class="mono">{{ $tx->reference ?: '—' }}</td>
          <td><span class="badge {{ $tx->type === 'credit' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($tx->type) }}</span></td>
          <td><strong>{{ $tx->type === 'credit' ? '+' : '-' }}₹{{ number_format($tx->amount, 2) }}</strong></td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--subtle);padding:2rem;">No wallet transactions yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
