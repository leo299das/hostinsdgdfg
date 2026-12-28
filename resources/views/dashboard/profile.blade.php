@extends('layouts.portal')
@section('title', 'Profile — Mine X Hosting')
@section('page_title', 'Account Profile')

@section('content')
<div class="card card-pad" style="max-width:620px;">
  <form action="{{ route('dashboard.profile.update') }}" method="POST">
    @csrf
    <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
    <div class="form-group"><label class="form-label">Email Address</label><input type="email" class="form-control" value="{{ $user->email }}" disabled></div>
    <div class="grid-2">
      <div class="form-group"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
      <div class="form-group"><label class="form-label">Company / Server Name</label><input type="text" name="company" class="form-control" value="{{ old('company', $user->company) }}"></div>
    </div>
    <div class="grid-2">
      <div class="form-group"><label class="form-label">New Password (optional)</label><input type="password" name="new_password" class="form-control"></div>
      <div class="form-group"><label class="form-label">Confirm New Password</label><input type="password" name="new_password_confirmation" class="form-control"></div>
    </div>
    <button type="submit" class="btn btn-red">Save Profile</button>
  </form>
</div>
@endsection
