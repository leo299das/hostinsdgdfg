@extends('layouts.app')
@section('title', 'Order Cart & Checkout — Mine X Hosting')

@section('content')
@php $comingSoon = \App\Models\Setting::getValue('coming_soon_mode', '1') === '1'; @endphp
<section class="section section-off">
  <div class="container">
    <span class="eyebrow">Checkout</span>
    <h1 class="sec-title" style="margin-bottom:2rem;">Your order cart.</h1>

    @if($comingSoon)
      <div class="alert alert-err" style="margin-bottom:1.5rem;">
        <span><i class="fa-solid fa-clock"></i> <strong>Coming Soon:</strong> Public ordering is paused until our VPS infrastructure launches. Join the waitlist or apply for Creator Engagement!</span>
        <a href="{{ route('creators') }}" class="btn btn-red btn-sm">Creator Engagement</a>
      </div>
    @endif

    @if(empty($cart))
      <div class="card card-pad" style="text-align:center;padding:4rem 1.5rem;">
        <i class="fa-solid fa-bag-shopping" style="font-size:2.5rem;color:var(--subtle);margin:0 auto 1rem;"></i>
        <h3 style="font-family:var(--head);margin-bottom:0.5rem;">Your cart is empty</h3>
        <p style="color:var(--muted);margin-bottom:1.5rem;">Choose a Minecraft or KVM Cloud VPS plan to get started.</p>
        <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;"><a href="{{ route('minecraft') }}" class="btn btn-red">Browse Minecraft</a><a href="{{ route('vps') }}" class="btn btn-black">Browse VPS</a></div>
      </div>
    @else
      <div class="split-layout split-layout-cart">
        <div>
          <div class="table-wrap" style="margin-bottom:1.25rem;">
            <table class="mx-table">
              <thead><tr><th>Service</th><th>Configuration</th><th>Cycle</th><th>Price</th><th></th></tr></thead>
              <tbody>
                @foreach($cart as $key => $item)
                  <tr>
                    <td><strong>{{ $item['plan_name'] }}</strong><div style="font-size:0.78rem;color:var(--subtle);">{{ $item['hostname'] }}</div></td>
                    <td style="font-size:0.82rem;color:var(--muted);">{{ $item['location'] }}<br>{{ $item['software_os'] }}</td>
                    <td><span class="badge">{{ strtoupper($item['billing_cycle']) }}</span></td>
                    <td><strong>₹{{ number_format($item['price'], 2) }}</strong></td>
                    <td><form action="{{ route('cart.remove', $key) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button></form></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <div class="card card-pad">
            <strong style="display:block;font-size:0.9rem;margin-bottom:0.65rem;">Promo / Discount Code</strong>
            @if($coupon)
              <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
                <span class="badge badge-red">{{ $coupon->code }} APPLIED (-₹{{ number_format($discount, 2) }})</span>
                <form action="{{ route('cart.coupon.remove') }}" method="POST">@csrf @method('DELETE')<button type="submit" class="btn btn-outline btn-sm">Remove</button></form>
              </div>
            @else
              <form action="{{ route('cart.coupon.apply') }}" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;">
                @csrf
                <input type="text" name="code" class="form-control" placeholder="Enter coupon (e.g. MINEX10)" required style="flex:1;min-width:160px;text-transform:uppercase;">
                <button type="submit" class="btn btn-black">Apply</button>
              </form>
            @endif
          </div>
        </div>

        <div class="card card-pad" style="border-top:3px solid var(--red);">
          <h3 style="font-family:var(--head);font-size:1.25rem;margin-bottom:1rem;">Order Summary</h3>
          <div style="display:flex;justify-content:space-between;font-size:0.9rem;color:var(--muted);margin-bottom:6px;"><span>Subtotal</span><span>₹{{ number_format($subtotal, 2) }}</span></div>
          @if($discount > 0)
            <div style="display:flex;justify-content:space-between;font-size:0.9rem;color:var(--red);margin-bottom:6px;"><span>Discount ({{ $coupon->code }})</span><span>-₹{{ number_format($discount, 2) }}</span></div>
          @endif
          <div style="display:flex;justify-content:space-between;padding:0.9rem 0 1rem;margin-bottom:1rem;border-top:1px solid var(--line);border-bottom:1px solid var(--line);">
            <strong style="color:var(--black);">Total Due</strong>
            <strong style="font-family:var(--head);font-size:1.65rem;color:var(--red);">₹{{ number_format($total, 2) }}</strong>
          </div>
          @auth
            <form action="{{ route('checkout') }}" method="POST">
              @csrf
              <div class="form-group">
                <label class="form-label">Payment Method</label>
                <select name="payment_method" class="form-control">
                  <option value="FamPay (UPI)">FamPay (UPI QR / Deep-Link)</option>
                  <option value="Wallet Balance">Wallet Balance (₹{{ number_format(auth()->user()->wallet_balance, 2) }})</option>
                  <option value="UPI">Other UPI App</option>
                  <option value="Bank Transfer">Bank Transfer (IMPS/NEFT)</option>
                </select>
              </div>
              <div class="form-group"><label class="form-label">Order Notes (optional)</label><textarea name="notes" rows="2" class="form-control" placeholder="Any setup instructions..."></textarea></div>
              <button type="submit" class="btn btn-red btn-lg" style="width:100%;">Place Order &amp; Pay with FamPay</button>
            </form>
          @else
            <p style="font-size:0.88rem;color:var(--muted);margin-bottom:1rem;">Sign in or register to complete your order.</p>
            <div style="display:flex;flex-direction:column;gap:8px;"><a href="{{ route('login') }}" class="btn btn-red" style="width:100%;">Sign In to Checkout</a><a href="{{ route('register') }}" class="btn btn-outline" style="width:100%;">Create Account</a></div>
          @endauth
        </div>
      </div>
    @endif
  </div>
</section>
@endsection
