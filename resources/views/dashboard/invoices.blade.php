@extends('layouts.portal')
@section('title', 'Invoices — Mine X Hosting')
@section('page_title', 'My Invoices')

@section('content')
<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Invoice #</th><th>Type</th><th>Amount</th><th>Status</th><th>Due Date</th><th></th></tr></thead>
    <tbody>
      @forelse($invoices as $inv)
        <tr>
          <td class="mono"><strong>{{ $inv->invoice_number }}</strong></td>
          <td>{{ $inv->invoice_type === 'wallet_topup' ? 'Wallet Top-Up' : 'Order' }}</td>
          <td><strong>₹{{ number_format($inv->amount, 2) }}</strong></td>
          <td><span class="badge {{ $inv->status === 'paid' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($inv->status) }}</span></td>
          <td>{{ $inv->due_date?->format('d M Y') ?? '—' }}</td>
          <td><a href="{{ route('invoices.show', $inv) }}" class="btn btn-outline btn-sm">{{ $inv->status === 'unpaid' ? 'Pay Now' : 'View' }}</a></td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--subtle);padding:2rem;">No invoices yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
