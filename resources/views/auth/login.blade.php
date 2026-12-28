@extends('layouts.app')
@section('title', 'Sign In — Mine X Hosting')

@section('content')
<section class="section section-off">
  <div class="container">
    <div class="card auth-split-card">
      <div style="position:relative;min-height:420px;background:var(--black);" class="hide-sm">
        <img src="{{ asset('images/datacenter-corridor.jpg') }}" alt="Mine X Hosting" style="width:100%;height:100%;object-fit:cover;opacity:0.42;">
        <div style="position:absolute;inset:0;padding:2.5rem;display:flex;flex-direction:column;justify-content:flex-end;background:linear-gradient(to top,rgba(10,10,12,0.94),transparent);">
          <span class="badge badge-red" style="width:max-content;margin-bottom:0.8rem;">Client Portal</span>
          <h2 style="font-family:var(--head);color:#fff;font-size:1.75rem;line-height:1.15;">Manage orders, invoices, tickets &amp; servers.</h2>
        </div>
      </div>
      <div class="card-pad auth-form-pad">
        <span class="eyebrow">Account Access</span>
        <h1 style="font-family:var(--head);font-size:1.75rem;margin-bottom:1.5rem;">Sign In</h1>
        <form action="{{ route('login.post') }}" method="POST">
          @csrf
          <div class="form-group"><label class="form-label">Email Address</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required>@error('email')<div class="form-err">{{ $message }}</div>@enderror</div>
          <div class="form-group"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
          <label style="display:flex;align-items:center;gap:8px;font-size:0.84rem;color:var(--muted);margin-bottom:1.25rem;"><input type="checkbox" name="remember" style="accent-color:#cc0000;"> Keep me signed in</label>
          <button type="submit" class="btn btn-red" style="width:100%;">Sign In to Portal</button>
        </form>
        <p style="margin-top:1.25rem;font-size:0.86rem;color:var(--muted);text-align:center;">New to Mine X Hosting? <a href="{{ route('register') }}" style="color:var(--red);font-weight:600;">Create an account</a></p>
      </div>
    </div>
  </div>
</section>
@endsection
