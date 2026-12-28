@extends('layouts.portal')
@section('title', 'Kharchify Budget & Expense Manager — Mine X Hosting')
@section('page_title', 'Kharchify · Budget & Expense Manager')

@section('content')
<div class="card card-pad" style="margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
  <form method="GET" action="{{ route('admin.kharchify') }}" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
    <input type="month" name="month" value="{{ $month }}" class="form-control" style="padding:8px 12px;width:auto;">
    <select name="category" class="form-control" style="padding:8px 12px;width:auto;">
      <option value="">All Categories</option>
      @foreach($categories as $c)<option value="{{ $c }}" @selected($categoryFilter === $c)>{{ $c }}</option>@endforeach
    </select>
    <button type="submit" class="btn btn-black btn-sm">Filter</button>
  </form>
  <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
    <span class="badge badge-outline-red">Role: {{ strtoupper(str_replace('_',' ', auth()->user()->role)) }}</span>
    <a href="{{ route('admin.kharchify.export', ['month' => $month]) }}" class="btn btn-outline btn-sm"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
  </div>
</div>

<div class="grid-4" style="margin-bottom:1.75rem;">
  <div class="stat-card"><small>Monthly Revenue ({{ $month }})</small><strong>₹{{ number_format($monthlyRevenue, 0) }}</strong></div>
  <div class="stat-card red-top"><small>Total Expenses</small><strong style="color:var(--red);">₹{{ number_format($totalSpent, 0) }}</strong></div>
  <div class="stat-card">
    <small>Monthly Budget Pool</small><strong>₹{{ number_format($totalBudget, 0) }}</strong>
    <div style="height:6px;background:var(--soft);margin-top:8px;border-radius:3px;overflow:hidden;"><div class="anim-bar" data-width="{{ $utilization }}%" style="height:100%;width:0%;background:{{ $utilization >= 90 ? 'var(--red)' : 'var(--black)' }};transition:width 0.9s var(--ease);"></div></div>
    <div class="mono" style="font-size:0.72rem;color:var(--subtle);margin-top:4px;">{{ $utilization }}% utilized</div>
  </div>
  <div class="stat-card {{ $netProfit < 0 ? 'red-top' : '' }}"><small>Net Profit / Loss</small><strong style="color:{{ $netProfit < 0 ? 'var(--red)' : 'var(--black)' }};">{{ $netProfit < 0 ? '-' : '' }}₹{{ number_format(abs($netProfit), 0) }}</strong></div>
</div>

<div class="grid-2" style="align-items:start;margin-bottom:1.75rem;">
  <div class="card card-pad">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.75rem;margin-bottom:1.25rem;">
      <h2 style="font-family:var(--head);font-size:1.15rem;">6-Month Revenue vs. Expenses</h2>
      <div style="display:flex;gap:12px;font-size:0.72rem;font-family:var(--mono);color:var(--subtle);">
        <span><span style="display:inline-block;width:9px;height:9px;background:var(--black);margin-right:4px;"></span>Revenue</span>
        <span><span style="display:inline-block;width:9px;height:9px;background:var(--red);margin-right:4px;"></span>Expenses</span>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:repeat(6,1fr);gap:8px;align-items:end;height:190px;border-bottom:1px solid var(--line);padding-bottom:8px;">
      @foreach($trend as $t)
        <div style="display:flex;flex-direction:column;align-items:center;height:100%;justify-content:flex-end;gap:6px;">
          <div style="display:flex;align-items:flex-end;gap:4px;height:150px;width:100%;justify-content:center;">
            <div title="Revenue: ₹{{ number_format($t['revenue'], 0) }}" style="width:12px;height:{{ max(3, round(($t['revenue'] / $maxTrend) * 145)) }}px;background:var(--black);border-radius:2px 2px 0 0;"></div>
            <div title="Expense: ₹{{ number_format($t['expense'], 0) }}" style="width:12px;height:{{ max(3, round(($t['expense'] / $maxTrend) * 145)) }}px;background:var(--red);border-radius:2px 2px 0 0;"></div>
          </div>
          <span class="mono" style="font-size:0.64rem;color:var(--subtle);">{{ explode(' ', $t['label'])[0] }}</span>
        </div>
      @endforeach
    </div>
  </div>

  <div class="card card-pad">
    <h2 style="font-family:var(--head);font-size:1.15rem;margin-bottom:1rem;">Category Budgets ({{ $month }})</h2>
    <div style="display:flex;flex-direction:column;gap:11px;max-height:220px;overflow-y:auto;padding-right:4px;">
      @foreach($categorySummary as $cs)
        <div>
          <div style="display:flex;justify-content:space-between;font-size:0.82rem;margin-bottom:4px;gap:8px;flex-wrap:wrap;">
            <span><strong>{{ $cs['category'] }}</strong> @if($cs['over'])<span class="badge badge-red" style="padding:1px 6px;font-size:0.58rem;">OVER</span>@endif</span>
            <span class="mono" style="color:var(--muted);">₹{{ number_format($cs['spent'], 0) }} / ₹{{ number_format($cs['limit'], 0) }}</span>
          </div>
          <div style="height:6px;background:var(--soft);border-radius:3px;overflow:hidden;"><div class="anim-bar" data-width="{{ $cs['pct'] }}%" style="height:100%;width:0%;background:{{ $cs['over'] ? 'var(--red)' : 'var(--black)' }};transition:width 0.9s var(--ease);"></div></div>
        </div>
      @endforeach
    </div>
  </div>
</div>

<div class="grid-2" style="align-items:start;margin-bottom:1.75rem;">
  <form action="{{ route('admin.kharchify.expenses.store') }}" method="POST" class="card card-pad">
    @csrf
    <h3 style="font-family:var(--head);font-size:1.1rem;margin-bottom:1rem;">Log New Expense</h3>
    <div class="grid-2">
      <div class="form-group"><label class="form-label">Title</label><input type="text" name="title" class="form-control" required placeholder="e.g. Mumbai AMD Node"></div>
      <div class="form-group"><label class="form-label">Category</label><select name="category" class="form-control">@foreach($categories as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach</select></div>
    </div>
    <div class="grid-3">
      <div class="form-group"><label class="form-label">Amount (₹)</label><input type="number" name="amount" min="1" step="0.01" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Date</label><input type="date" name="expense_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
      <div class="form-group"><label class="form-label">Vendor</label><input type="text" name="vendor" class="form-control"></div>
    </div>
    <button type="submit" class="btn btn-red">Add Expense</button>
  </form>

  <form action="{{ route('admin.kharchify.budgets.save') }}" method="POST" class="card card-pad">
    @csrf
    <h3 style="font-family:var(--head);font-size:1.1rem;margin-bottom:1rem;">Set Monthly Budget Cap</h3>
    <div class="form-group"><label class="form-label">Category</label><select name="category" class="form-control">@foreach($categories as $c)<option value="{{ $c }}">{{ $c }}</option>@endforeach</select></div>
    <div class="grid-2">
      <div class="form-group"><label class="form-label">Month</label><input type="month" name="month" class="form-control" value="{{ $month }}" required></div>
      <div class="form-group"><label class="form-label">Limit (₹)</label><input type="number" name="limit_amount" min="0" step="100" class="form-control" required></div>
    </div>
    <button type="submit" class="btn btn-black">Save Budget Limit</button>
  </form>
</div>

<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Date</th><th>Title</th><th>Category</th><th>Vendor</th><th>Amount</th><th></th></tr></thead>
    <tbody>
      @forelse($expenses as $e)
        <tr>
          <td class="mono">{{ $e->expense_date->format('d M Y') }}</td>
          <td><strong>{{ $e->title }}</strong></td>
          <td><span class="badge">{{ $e->category }}</span></td>
          <td>{{ $e->vendor ?: '—' }}</td>
          <td style="color:var(--red);"><strong>₹{{ number_format($e->amount, 2) }}</strong></td>
          <td><form action="{{ route('admin.kharchify.expenses.delete', $e) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="btn btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button></form></td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--subtle);padding:2rem;">No expenses logged for this period.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
