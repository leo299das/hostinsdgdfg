@extends('layouts.portal')
@section('title', 'Manage Invoices — Mine X Hosting')
@section('page_title', 'Invoices & FamPay Verification')

@section('content')
<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Invoice</th><th>Client</th><th>Type</th><th>Amount</th><th>UTR / Ref</th><th>Proof</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      @forelse($invoices as $inv)
        <tr>
          <td class="mono"><strong>{{ $inv->invoice_number }}</strong></td>
          <td>{{ $inv->user->name }}<div style="font-size:0.75rem;color:var(--subtle);">{{ $inv->user->email }}</div></td>
          <td>{{ $inv->invoice_type === 'wallet_topup' ? 'Top-Up' : 'Order' }}</td>
          <td><strong>₹{{ number_format($inv->amount, 2) }}</strong></td>
          <td class="mono">{{ $inv->payment_reference ?: '—' }}</td>
          <td>@if($inv->payment_proof)<a href="{{ asset('storage/' . $inv->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">View</a>@else — @endif</td>
          <td><span class="badge {{ $inv->status === 'paid' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($inv->status) }}</span></td>
          <td>
            @if($inv->status !== 'paid')
              <form action="{{ route('admin.invoices.approve', $inv) }}" method="POST">@csrf<button type="submit" class="btn btn-red btn-sm">Approve Paid</button></form>
            @else
              <span class="mono" style="font-size:0.72rem;color:var(--subtle);">{{ $inv->paid_at?->format('d M') }}</span>
            @endif
          </td>
        </tr>
      @empty
        <tr><td colspan="8" style="text-align:center;color:var(--subtle);padding:2rem;">No invoices yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
