@extends('layouts.portal')
@section('title', 'Promo Codes — Mine X Hosting')
@section('page_title', 'Promo Codes & Discounts')

@section('content')
<form action="{{ route('admin.coupons.store') }}" method="POST" class="card card-pad" style="margin-bottom:1.5rem;">
  @csrf
  <h3 style="font-family:var(--head);font-size:1.1rem;margin-bottom:1rem;">Create Promo Code</h3>
  <div class="grid-4">
    <div class="form-group"><label class="form-label">Code</label><input type="text" name="code" class="form-control" required placeholder="SUMMER20" style="text-transform:uppercase;"></div>
    <div class="form-group"><label class="form-label">Type</label><select name="type" class="form-control"><option value="percent">Percent (%)</option><option value="fixed">Fixed (₹)</option></select></div>
    <div class="form-group"><label class="form-label">Value</label><input type="number" name="value" min="1" step="0.01" class="form-control" required></div>
    <div class="form-group"><label class="form-label">Min Order (₹)</label><input type="number" name="min_order" min="0" step="1" class="form-control" value="0"></div>
  </div>
  <button type="submit" class="btn btn-red btn-sm">Create Coupon</button>
</form>

<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Code</th><th>Discount</th><th>Min Order</th><th>Uses</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @forelse($coupons as $c)
        <tr>
          <td class="mono"><strong>{{ $c->code }}</strong></td>
          <td>{{ $c->type === 'percent' ? $c->value . '%' : '₹' . $c->value }}</td>
          <td>₹{{ number_format($c->min_order, 0) }}</td>
          <td>{{ $c->used_count }} / {{ $c->max_uses ?? '∞' }}</td>
          <td><span class="badge {{ $c->is_active ? 'badge-black' : 'badge-red' }}">{{ $c->is_active ? 'ACTIVE' : 'OFF' }}</span></td>
          <td><form action="{{ route('admin.coupons.delete', $c) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button></form></td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--subtle);padding:2rem;">No promo codes yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
