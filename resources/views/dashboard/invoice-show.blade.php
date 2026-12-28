@extends('layouts.portal')
@section('title', 'Invoice ' . $invoice->invoice_number)
@section('page_title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="split-layout split-layout-invoice">
  <div class="card card-pad">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;padding-bottom:1.25rem;margin-bottom:1.25rem;border-bottom:1px solid var(--line);">
      <div>
        <img src="{{ asset('images/minex-logo.png') }}" alt="Mine X" style="width:52px;height:52px;object-fit:contain;margin-bottom:0.4rem;background:transparent;">
        <strong style="font-family:var(--head);font-size:1.15rem;">Mine X Hosting</strong>
        <div class="mono" style="font-size:0.78rem;color:var(--subtle);">Invoice #{{ $invoice->invoice_number }}</div>
      </div>
      <div style="text-align:right;">
        <span class="badge {{ $invoice->status === 'paid' ? 'badge-black' : ($invoice->status === 'unpaid' ? 'badge-red' : 'badge-outline-red') }}">{{ strtoupper($invoice->status) }}</span>
        <div style="font-size:0.82rem;color:var(--subtle);margin-top:6px;">Due: {{ $invoice->due_date?->format('d M Y') ?? '—' }}</div>
      </div>
    </div>

    <div style="margin-bottom:1.25rem;font-size:0.9rem;">
      <strong>Billed To:</strong> {{ $invoice->user->name }} ({{ $invoice->user->email }})
      @if($invoice->invoice_type === 'wallet_topup')<span class="badge badge-outline-red" style="margin-left:6px;">WALLET TOP-UP</span>@endif
    </div>

    <div class="table-wrap" style="margin-bottom:1.25rem;">
      <table class="mx-table">
        <thead><tr><th>Item</th><th>Cycle</th><th style="text-align:right;">Amount</th></tr></thead>
        <tbody>
          @if($invoice->invoice_type === 'wallet_topup')
            <tr><td><strong>Mine X Wallet Credit Top-Up</strong></td><td>One-time</td><td style="text-align:right;">₹{{ number_format($invoice->amount, 2) }}</td></tr>
          @else
            @foreach($invoice->order?->services ?? [] as $s)
              <tr><td><strong>{{ $s->plan->name ?? 'Service' }}</strong> — {{ $s->name }}</td><td>{{ ucfirst($s->billing_cycle) }}</td><td style="text-align:right;">₹{{ number_format($s->price_recurring, 2) }}</td></tr>
            @endforeach
            @if($invoice->order && $invoice->order->discount > 0)
              <tr><td colspan="2" style="color:var(--red);">Promo Discount ({{ $invoice->order->coupon_code }})</td><td style="text-align:right;color:var(--red);">-₹{{ number_format($invoice->order->discount, 2) }}</td></tr>
            @endif
          @endif
        </tbody>
      </table>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:1rem;">
      <button type="button" onclick="window.print()" class="btn btn-outline btn-sm"><i class="fa-solid fa-print"></i> Print Invoice</button>
      <div style="text-align:right;"><small style="color:var(--subtle);display:block;">TOTAL DUE</small><strong style="font-family:var(--head);font-size:1.9rem;color:var(--red);">₹{{ number_format($invoice->amount, 2) }}</strong></div>
    </div>

    @if($invoice->payment_proof)
      <div style="margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid var(--line);">
        <strong style="font-size:0.84rem;display:block;margin-bottom:6px;">Uploaded Payment Proof</strong>
        <a href="{{ asset('storage/' . $invoice->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm"><i class="fa-solid fa-image"></i> View Screenshot</a>
      </div>
    @endif
  </div>

  <div class="card card-pad" style="border-top:3px solid var(--red);">
    @if($invoice->status === 'paid')
      <span class="badge badge-black" style="margin-bottom:0.8rem;">PAID &amp; VERIFIED</span>
      <h3 style="font-family:var(--head);margin-bottom:0.4rem;">Payment Completed</h3>
      <p style="font-size:0.88rem;color:var(--muted);">Method: <strong>{{ $invoice->payment_method }}</strong><br>Ref: <span class="mono">{{ $invoice->payment_reference }}</span><br>Paid: {{ $invoice->paid_at?->format('d M Y, H:i') }}</p>
    @else
      <span class="badge badge-red" style="margin-bottom:0.75rem;">{{ $invoice->status === 'verification' ? 'UNDER VERIFICATION' : 'FAMPAY / UPI CHECKOUT' }}</span>
      <h3 style="font-family:var(--head);font-size:1.2rem;margin-bottom:0.35rem;">Pay with FamPay</h3>
      <p style="font-size:0.82rem;color:var(--muted);margin-bottom:1rem;">{{ $fampayNote }}</p>

      <div style="text-align:center;background:var(--off);border:1px solid var(--line);border-radius:8px;padding:1rem;margin-bottom:1rem;">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ rawurlencode($upiUri) }}" alt="FamPay UPI QR Code" style="width:176px;height:176px;margin:0 auto 0.75rem;border:4px solid #fff;background:#fff;">
        <div class="mono" style="font-size:0.84rem;font-weight:700;color:var(--black);" id="fp-upi">{{ $fampayUpi }}</div>
        <div style="font-size:0.75rem;color:var(--subtle);margin-bottom:0.75rem;">Payee: {{ $fampayName }} · Exact: <strong>₹{{ number_format($invoice->amount, 2) }}</strong></div>
        <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;">
          <button type="button" class="btn btn-outline btn-sm" onclick="navigator.clipboard?.writeText('{{ $fampayUpi }}');this.textContent='Copied!'"><i class="fa-solid fa-copy"></i> Copy UPI ID</button>
          <a href="{{ $upiUri }}" class="btn btn-black btn-sm"><i class="fa-solid fa-mobile-screen"></i> Open FamPay / UPI</a>
        </div>
      </div>

      <form action="{{ route('invoices.pay', $invoice) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">Payment Method</label>
          <select name="payment_method" class="form-control">
            <option value="FamPay (UPI)" @selected($invoice->payment_method === 'FamPay (UPI)')>FamPay (UPI)</option>
            <option value="UPI" @selected($invoice->payment_method === 'UPI')>Other UPI App</option>
            <option value="Bank Transfer" @selected($invoice->payment_method === 'Bank Transfer')>Bank Transfer</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">12-Digit UTR / Transaction Reference</label><input type="text" name="payment_reference" class="form-control" value="{{ old('payment_reference', $invoice->payment_reference) }}" placeholder="e.g. 436120984512" required></div>
        <div class="form-group"><label class="form-label">Payment Screenshot (optional, max 4 MB)</label><input type="file" name="payment_proof" accept="image/*" class="form-control" style="padding:7px;"></div>
        <button type="submit" class="btn btn-red" style="width:100%;">Submit Payment Proof</button>
      </form>

      @if($invoice->invoice_type !== 'wallet_topup' && (float) auth()->user()->wallet_balance >= (float) $invoice->amount)
        <form action="{{ route('invoices.wallet_pay', $invoice) }}" method="POST" style="margin-top:0.85rem;padding-top:0.85rem;border-top:1px solid var(--line);">
          @csrf
          <button type="submit" class="btn btn-black" style="width:100%;"><i class="fa-solid fa-wallet"></i> Pay Instantly with Wallet (₹{{ number_format(auth()->user()->wallet_balance, 2) }})</button>
        </form>
      @endif
    @endif
  </div>
</div>
@endsection
