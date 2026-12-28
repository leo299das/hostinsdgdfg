@extends('layouts.app')
@section('title', 'Create Account — Mine X Hosting')

@section('content')
<section class="section section-off">
  <div class="container">
    <div class="card card-pad" style="max-width:520px;margin:0 auto;">
      <span class="eyebrow">Get Started</span>
      <h1 style="font-family:var(--head);font-size:1.75rem;margin-bottom:1.25rem;">Create Client Account</h1>
      <form action="{{ route('register.post') }}" method="POST">
        @csrf
        <div class="form-group"><label class="form-label">Full Name</label><input type="text" name="name" value="{{ old('name') }}" class="form-control" required>@error('name')<div class="form-err">{{ $message }}</div>@enderror</div>
        <div class="form-group"><label class="form-label">Email Address</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required>@error('email')<div class="form-err">{{ $message }}</div>@enderror</div>
        <div class="form-group"><label class="form-label">Phone / WhatsApp (optional)</label><input type="text" name="phone" value="{{ old('phone') }}" class="form-control"></div>
        <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required>@error('password')<div class="form-err">{{ $message }}</div>@enderror</div>
        <div class="form-group"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
        <button type="submit" class="btn btn-red" style="width:100%;">Create Account</button>
      </form>
      <p style="margin-top:1.25rem;font-size:0.86rem;color:var(--muted);text-align:center;">Already registered? <a href="{{ route('login') }}" style="color:var(--red);font-weight:600;">Sign in</a></p>
    </div>
  </div>
</section>
@endsection
