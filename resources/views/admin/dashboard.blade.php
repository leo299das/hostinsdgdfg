@extends('layouts.portal')
@section('title', 'Admin Command Center — Mine X Hosting')
@section('page_title', 'Executive Overview')

@section('content')
<div class="card card-pad" style="margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;border-left:4px solid var(--red);">
  <div style="display:flex;align-items:center;gap:12px;">
    <img src="{{ asset('images/minex-logo.png') }}" alt="Mine X" style="width:46px;height:46px;object-fit:contain;background:transparent;">
    <div>
      <strong style="font-family:var(--head);font-size:1.1rem;color:var(--black);display:block;line-height:1.1;">Mine X Command Center</strong>
      <small style="color:var(--subtle);font-family:var(--mono);font-size:0.7rem;">Role: {{ strtoupper(str_replace('_',' ', auth()->user()->role)) }} · {{ now()->format('d M Y') }}</small>
    </div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    @if(auth()->user()->canManageFinance())
      <a href="{{ route('admin.invoices') }}" class="btn btn-red btn-sm"><i class="fa-solid fa-receipt"></i> Verify Payments ({{ $stats['pending_invoices'] }})</a>
      <a href="{{ route('admin.kharchify') }}" class="btn btn-black btn-sm"><i class="fa-solid fa-wallet"></i> Kharchify Budget</a>
    @endif
    @if(auth()->user()->canManageSupport())
      <a href="{{ route('admin.tickets') }}" class="btn btn-outline btn-sm"><i class="fa-solid fa-ticket"></i> Tickets ({{ $stats['open_tickets'] }})</a>
    @endif
  </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:1rem;margin-bottom:1.5rem;">
  <div class="stat-card">
    <small>Total Paid Revenue</small>
    <strong data-count="{{ $stats['revenue'] }}" data-prefix="₹" data-decimals="0">₹{{ number_format($stats['revenue'], 0) }}</strong>
    <span class="mono" style="font-size:0.68rem;color:var(--subtle);">This month: ₹{{ number_format($stats['month_revenue'], 0) }}</span>
  </div>
  <div class="stat-card red-top">
    <small>Monthly Expenses</small>
    <strong style="color:var(--red);" data-count="{{ $stats['month_expense'] }}" data-prefix="₹" data-decimals="0">₹{{ number_format($stats['month_expense'], 0) }}</strong>
    <span class="mono" style="font-size:0.68rem;color:var(--subtle);">Kharchify ledger</span>
  </div>
  <div class="stat-card {{ $stats['month_profit'] < 0 ? 'red-top' : '' }}">
    <small>Monthly Net Profit</small>
    <strong style="color:{{ $stats['month_profit'] < 0 ? 'var(--red)' : 'var(--black)' }};">{{ $stats['month_profit'] < 0 ? '-' : '' }}₹{{ number_format(abs($stats['month_profit']), 0) }}</strong>
    <span class="mono" style="font-size:0.68rem;color:var(--subtle);">Revenue − Expenses</span>
  </div>
  <div class="stat-card">
    <small>Active Services</small>
    <strong data-count="{{ $stats['active_services'] }}" data-decimals="0">{{ $stats['active_services'] }}</strong>
    <span class="mono" style="font-size:0.68rem;color:var(--subtle);">{{ $stats['clients'] }} registered clients</span>
  </div>
  <div class="stat-card red-top">
    <small>Action Queue</small>
    <strong>{{ $stats['pending_invoices'] + $stats['open_tickets'] }}</strong>
    <span class="mono" style="font-size:0.68rem;color:var(--subtle);">{{ $stats['pending_invoices'] }} invoices · {{ $stats['open_tickets'] }} tickets</span>
  </div>
</div>

<div class="admin-chart-row">
  <div class="card card-pad">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:0.5rem;">
      <div>
        <strong style="font-family:var(--head);font-size:1.1rem;color:var(--black);display:block;">Revenue vs. Kharchify Expenses</strong>
        <small style="color:var(--subtle);font-size:0.78rem;">Rolling 6-month financial performance (INR)</small>
      </div>
      <span class="badge">LIVE MYSQL</span>
    </div>
    <div style="position:relative;height:260px;"><canvas id="chart-rev-exp"></canvas></div>
  </div>

  <div class="card card-pad">
    <div style="margin-bottom:1rem;">
      <strong style="font-family:var(--head);font-size:1.1rem;color:var(--black);display:block;">Services by Status</strong>
      <small style="color:var(--subtle);font-size:0.78rem;">Manual Pterodactyl lifecycle</small>
    </div>
    <div style="position:relative;height:220px;"><canvas id="chart-services"></canvas></div>
  </div>
</div>

<div class="grid-2" style="align-items:stretch;margin-bottom:1.5rem;">
  <div class="card card-pad">
    <div style="margin-bottom:1rem;">
      <strong style="font-family:var(--head);font-size:1.1rem;color:var(--black);display:block;">Expenses by Category</strong>
      <small style="color:var(--subtle);font-size:0.78rem;">Top Kharchify spend buckets</small>
    </div>
    <div style="position:relative;height:230px;"><canvas id="chart-exp-cat"></canvas></div>
  </div>

  <div class="card card-pad">
    <div style="margin-bottom:1rem;">
      <strong style="font-family:var(--head);font-size:1.1rem;color:var(--black);display:block;">Top Hosting Plans</strong>
      <small style="color:var(--subtle);font-size:0.78rem;">Active &amp; ordered services per plan</small>
    </div>
    <div style="position:relative;height:230px;"><canvas id="chart-top-plans"></canvas></div>
  </div>
</div>

<div class="grid-2" style="align-items:start;">
  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
      <h2 style="font-family:var(--head);font-size:1.05rem;">Recent Invoices</h2>
      @if(auth()->user()->canManageFinance())<a href="{{ route('admin.invoices') }}" style="color:var(--red);font-size:0.8rem;font-weight:600;">Manage all →</a>@endif
    </div>
    <div class="table-wrap">
      <table class="mx-table">
        <thead><tr><th>Invoice</th><th>Client</th><th>Amount</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($recentInvoices as $inv)
            <tr>
              <td class="mono"><strong>{{ $inv->invoice_number }}</strong></td>
              <td>{{ $inv->user->name }}</td>
              <td><strong>₹{{ number_format($inv->amount, 0) }}</strong></td>
              <td><span class="badge {{ $inv->status === 'paid' ? 'badge-black' : 'badge-red' }}">{{ strtoupper($inv->status) }}</span></td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--subtle);padding:1.5rem;">No invoices yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
      <h2 style="font-family:var(--head);font-size:1.05rem;">Recent Tickets</h2>
      @if(auth()->user()->canManageSupport())<a href="{{ route('admin.tickets') }}" style="color:var(--red);font-size:0.8rem;font-weight:600;">View all →</a>@endif
    </div>
    <div class="table-wrap">
      <table class="mx-table">
        <thead><tr><th>Ticket</th><th>Client</th><th>Status</th><th></th></tr></thead>
        <tbody>
          @forelse($recentTickets as $t)
            <tr>
              <td><strong>{{ $t->subject }}</strong></td>
              <td>{{ $t->user->name }}</td>
              <td><span class="badge {{ $t->status === 'answered' ? 'badge-red' : '' }}">{{ strtoupper(str_replace('_',' ',$t->status)) }}</span></td>
              <td><a href="{{ route('tickets.show', $t) }}" class="btn btn-outline btn-sm">Open</a></td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--subtle);padding:1.5rem;">No tickets yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(() => {
  Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
  Chart.defaults.color = '#52525b';
  const gridColor = '#efefef';

  new Chart(document.getElementById('chart-rev-exp'), {
    type: 'line',
    data: {
      labels: @json($chartLabels),
      datasets: [
        { label: 'Revenue (₹)', data: @json($chartRevenue), borderColor: '#0a0a0c', backgroundColor: 'rgba(10,10,12,0.08)', borderWidth: 2.5, tension: 0.35, fill: true, pointBackgroundColor: '#0a0a0c', pointRadius: 4 },
        { label: 'Kharchify Expenses (₹)', data: @json($chartExpenses), borderColor: '#cc0000', backgroundColor: 'rgba(204,0,0,0.09)', borderWidth: 2.5, tension: 0.35, fill: true, pointBackgroundColor: '#cc0000', pointRadius: 4 },
      ],
    },
    options: { responsive: true, maintainAspectRatio: false, animation: { duration: 1100, easing: 'easeOutQuart' }, plugins: { legend: { position: 'top', align: 'end' } }, scales: { y: { beginAtZero: true, grid: { color: gridColor } }, x: { grid: { display: false } } } },
  });

  const svcVals = @json(array_values($serviceStatuses));
  new Chart(document.getElementById('chart-services'), {
    type: 'doughnut',
    data: { labels: @json(array_keys($serviceStatuses)), datasets: [{ data: svcVals.reduce((a, b) => a + b, 0) ? svcVals : [1, 0, 0, 0], backgroundColor: ['#0a0a0c', '#cc0000', '#71717a', '#d4d4d8'], borderWidth: 2, borderColor: '#ffffff' }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '66%', plugins: { legend: { position: 'bottom' } } },
  });

  new Chart(document.getElementById('chart-exp-cat'), {
    type: 'bar',
    data: { labels: @json($expenseByCat->pluck('category')->values()), datasets: [{ label: 'Spent (₹)', data: @json($expenseByCat->pluck('total')->map(fn($v)=>(float)$v)->values()), backgroundColor: '#cc0000', borderRadius: 4 }] },
    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, grid: { color: gridColor } }, y: { grid: { display: false } } } },
  });

  new Chart(document.getElementById('chart-top-plans'), {
    type: 'bar',
    data: { labels: @json($topPlans->pluck('name')->values()), datasets: [{ label: 'Services', data: @json($topPlans->pluck('count')->values()), backgroundColor: '#0a0a0c', borderRadius: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
  });
})();
</script>
@endpush
