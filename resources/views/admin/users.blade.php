@extends('layouts.portal')
@section('title', 'Users & Roles — Mine X Hosting')
@section('page_title', 'Users & RBAC Roles')

@section('content')
<div class="table-wrap">
  <table class="mx-table">
    <thead><tr><th>Name</th><th>Email</th><th>Services</th><th>Invoices</th><th>Tickets</th><th>Wallet</th><th>Role</th></tr></thead>
    <tbody>
      @foreach($users as $u)
        <tr>
          <td><strong>{{ $u->name }}</strong></td>
          <td>{{ $u->email }}</td>
          <td>{{ $u->services_count }}</td>
          <td>{{ $u->invoices_count }}</td>
          <td>{{ $u->tickets_count }}</td>
          <td>₹{{ number_format($u->wallet_balance, 0) }}</td>
          <td>
            <form action="{{ route('admin.users.role', $u) }}" method="POST" style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
              @csrf
              <select name="role" class="form-control" style="padding:5px 8px;width:auto;">
                @foreach(['super_admin','finance','support','client'] as $r)<option value="{{ $r }}" @selected($u->role === $r)>{{ strtoupper(str_replace('_',' ',$r)) }}</option>@endforeach
              </select>
              <button type="submit" class="btn btn-black btn-sm">Save</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
