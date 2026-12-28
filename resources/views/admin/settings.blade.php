@extends('layouts.portal')
@section('title', 'FamPay & Settings — Mine X Hosting')
@section('page_title', 'FamPay UPI & Global Settings')

@section('content')
<div class="card card-pad" style="max-width:680px;">
  <form action="{{ route('admin.settings.update') }}" method="POST">
    @csrf
    <h3 style="font-family:var(--head);margin-bottom:0.75rem;">Launch Mode (Coming Soon)</h3>
    <label style="display:flex;align-items:center;gap:8px;font-size:0.88rem;margin-bottom:1.25rem;padding:10px 12px;border:1px solid var(--red-border);background:var(--red-tint);border-radius:6px;">
      <input type="checkbox" name="coming_soon_mode" value="1" @checked($settings['coming_soon_mode'] === '1') style="accent-color:#cc0000;">
      <span><strong>Coming Soon Mode</strong> — Show pre-launch badges across the site and pause public checkout until launch</span>
    </label>

    <h3 style="font-family:var(--head);margin-bottom:1rem;">FamPay (FamX) UPI Checkout</h3>
    <div class="grid-2">
      <div class="form-group"><label class="form-label">FamPay UPI ID</label><input type="text" name="fampay_upi_id" class="form-control" value="{{ $settings['fampay_upi_id'] }}" required></div>
      <div class="form-group"><label class="form-label">Payee Display Name</label><input type="text" name="fampay_payee_name" class="form-control" value="{{ $settings['fampay_payee_name'] }}" required></div>
    </div>
    <div class="form-group"><label class="form-label">Checkout Instructions Note</label><textarea name="fampay_note" rows="2" class="form-control">{{ $settings['fampay_note'] }}</textarea></div>

    <h3 style="font-family:var(--head);margin:1.5rem 0 0.75rem;">Site-Wide Announcement Banner</h3>
    <label style="display:flex;align-items:center;gap:8px;font-size:0.88rem;margin-bottom:0.75rem;"><input type="checkbox" name="announcement_active" value="1" @checked($settings['announcement_active'] === '1') style="accent-color:#cc0000;"> Show red top banner across storefront</label>
    <div class="form-group"><label class="form-label">Banner Text</label><input type="text" name="announcement_text" class="form-control" value="{{ $settings['announcement_text'] }}"></div>

    <h3 style="font-family:var(--head);margin:1.5rem 0 0.75rem;">Discord Webhook Notifications</h3>
    <div class="form-group"><label class="form-label">Webhook URL (optional)</label><input type="url" name="discord_webhook_url" class="form-control" value="{{ $settings['discord_webhook_url'] }}" placeholder="https://discord.com/api/webhooks/..."></div>

    <button type="submit" class="btn btn-red">Save Settings</button>
  </form>
</div>
@endsection
