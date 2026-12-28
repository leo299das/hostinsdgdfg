@extends('layouts.portal')
@section('title', 'Manage Plans — Mine X Hosting')
@section('page_title', 'Hosting Plans')

@section('content')
<form action="{{ route('admin.plans.store') }}" method="POST" class="card card-pad" style="margin-bottom:1.5rem;">
  @csrf
  <h3 style="font-family:var(--head);font-size:1.1rem;margin-bottom:1rem;">Add New Plan</h3>
  <div class="grid-3">
    <div class="form-group"><label class="form-label">Category</label><select name="category_id" class="form-control">@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
    <div class="form-group"><label class="form-label">Plan Name</label><input type="text" name="name" class="form-control" required></div>
    <div class="form-group"><label class="form-label">Price / Month (₹)</label><input type="number" name="price_monthly" min="0" step="1" class="form-control" required></div>
  </div>
  <div class="grid-4">
    <div class="form-group"><label class="form-label">CPU</label><input type="text" name="cpu" class="form-control" required placeholder="200% CPU"></div>
    <div class="form-group"><label class="form-label">RAM (GB)</label><input type="number" name="ram_gb" min="1" class="form-control" required></div>
    <div class="form-group"><label class="form-label">Storage (GB)</label><input type="number" name="storage_gb" min="5" class="form-control" required></div>
    <div class="form-group"><label class="form-label">Storage Type</label><input type="text" name="storage_type" class="form-control" value="NVMe SSD" required></div>
  </div>
  <div style="display:flex;align-items:center;gap:1.25rem;flex-wrap:wrap;">
    <label style="display:flex;align-items:center;gap:8px;font-size:0.86rem;"><input type="checkbox" name="is_featured" value="1" style="accent-color:#cc0000;"> Featured</label>
    <button type="submit" class="btn btn-red btn-sm">Create Plan</button>
  </div>
</form>

<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Plan</th><th>Category</th><th>Specs</th><th>Price</th><th>Status</th><th></th></tr></thead>
    <tbody>
      @foreach($plans as $p)
        <tr>
          <td><strong>{{ $p->name }}</strong></td>
          <td>{{ $p->category->name }}</td>
          <td>{{ $p->cpu }} · {{ $p->ram_gb }}GB · {{ $p->storage_gb }}GB</td>
          <td><strong>₹{{ number_format($p->price_monthly, 0) }}</strong></td>
          <td><span class="badge {{ $p->is_active ? 'badge-black' : 'badge-red' }}">{{ $p->is_active ? 'ACTIVE' : 'HIDDEN' }}</span></td>
          <td><form action="{{ route('admin.plans.toggle', $p) }}" method="POST">@csrf<button type="submit" class="btn btn-outline btn-sm">Toggle</button></form></td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
