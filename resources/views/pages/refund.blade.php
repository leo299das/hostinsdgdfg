@extends('layouts.app')
@section('title', 'Terms of Service & Refund Policy — Mine X Hosting')

@section('content')
<section class="page-head">
  <img src="{{ asset('images/it-laptop-desk.jpg') }}" alt="Mine X Hosting Terms of Service and Refund Policy" class="bg">
  <div class="scrim"></div>
  <div class="container">
    <span class="eyebrow">Legal &amp; Buyer Protection</span>
    <h1>Terms of Service &amp; <span>Refund Policy.</span></h1>
    <p>Clear, fair policies governing all services provided by Mine X Hosting — including our 7-hour refund eligibility window and acceptable use standards.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:1.35rem;">
      <a href="#tos" class="btn btn-outline-white btn-sm"><i class="fa-solid fa-file-contract"></i> Terms of Service</a>
      <a href="#refund-policy" class="btn btn-red btn-sm"><i class="fa-solid fa-shield-halved"></i> 7-Hour Refund Policy</a>
    </div>
  </div>
</section>

<section class="section section-off" style="padding:2rem 0;">
  <div class="container grid-4">
    <div class="stat-card red-top reveal" style="padding:1rem 1.2rem;">
      <small>Refund Window</small>
      <strong style="font-size:1.45rem;color:var(--red);">7 Hours</strong>
      <span class="mono" style="font-size:0.68rem;color:var(--subtle);">From original purchase</span>
    </div>
    <div class="stat-card reveal d-1" style="padding:1rem 1.2rem;">
      <small>Terms Coverage</small>
      <strong style="font-size:1.45rem;">8 Rules</strong>
      <span class="mono" style="font-size:0.68rem;color:var(--subtle);">Fair use &amp; security</span>
    </div>
    <div class="stat-card red-top reveal d-2" style="padding:1rem 1.2rem;">
      <small>Chargebacks</small>
      <strong style="font-size:1.45rem;">Zero Tolerance</strong>
      <span class="mono" style="font-size:0.68rem;color:var(--subtle);">Contact support first</span>
    </div>
    <div class="stat-card reveal d-3" style="padding:1rem 1.2rem;">
      <small>Support Channel</small>
      <strong style="font-size:1.45rem;">Portal &amp; Discord</strong>
      <span class="mono" style="font-size:0.68rem;color:var(--subtle);">Official tracked support</span>
    </div>
  </div>
</section>

<section class="section" id="tos">
  <div class="container">
    <div class="sec-head reveal">
      <span class="eyebrow">Terms of Service (TOS)</span>
      <h2 class="sec-title">By using Mine X Hosting, you agree to:</h2>
      <p class="sec-desc">Purchasing or operating any service provided by Mine X Hosting constitutes full acceptance of the following eight terms.</p>
    </div>

    @php
      $terms = [
        ['num' => '01', 'icon' => 'fa-ban', 'title' => 'Prohibited Activities', 'text' => 'Hosting illegal content, DDoS attacks, phishing, malware, crypto mining, spam, or any abusive activity is strictly prohibited.'],
        ['num' => '02', 'icon' => 'fa-user-lock', 'title' => 'No Unauthorized Sharing or Reselling', 'text' => 'Account sharing, reselling, or transferring services without prior authorization from Mine X Hosting is not permitted.'],
        ['num' => '03', 'icon' => 'fa-sliders', 'title' => 'User Configurations & Third-Party Software', 'text' => 'Downtime or issues caused by user configuration, third-party software, plugins, mods, or misuse are not the responsibility of Mine X Hosting.'],
        ['num' => '04', 'icon' => 'fa-gauge-high', 'title' => 'Fair Resource Allocation', 'text' => 'Customers must not attempt to bypass or abuse allocated resources (CPU, RAM, Disk, Network, etc.). Abuse may result in suspension without notice.'],
        ['num' => '05', 'icon' => 'fa-shield-halved', 'title' => 'Right to Suspend or Terminate', 'text' => 'Mine X Hosting reserves the right to suspend, terminate, or restrict any service that violates these Terms or threatens the stability of our infrastructure.'],
        ['num' => '06', 'icon' => 'fa-database', 'title' => 'Customer Backup Responsibility', 'text' => 'Customers are responsible for maintaining their own backups unless a paid backup service is explicitly included with their plan.'],
        ['num' => '07', 'icon' => 'fa-headset', 'title' => 'Official Support Channels & Conduct', 'text' => 'Support is provided exclusively through our official Discord support system and Client Portal tickets. Abuse of staff, spam, or ticket misuse may result in suspension or denial of support.'],
        ['num' => '08', 'icon' => 'fa-wrench', 'title' => 'Maintenance & Temporary Fluctuations', 'text' => 'Temporary service interruptions, maintenance, network fluctuations, or software-related issues do not qualify as service failure if resolved within a reasonable timeframe.'],
      ];
    @endphp

    <div class="grid-2">
      @foreach($terms as $i => $t)
        <div class="card card-pad reveal {{ $i % 2 === 1 ? 'd-1' : '' }}" style="display:flex;gap:1.1rem;align-items:flex-start;">
          <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:center;gap:6px;">
            <span class="badge badge-red">{{ $t['num'] }}</span>
            <span style="width:38px;height:38px;border-radius:8px;background:var(--off);border:1px solid var(--line);display:inline-flex;align-items:center;justify-content:center;color:var(--black);font-size:0.95rem;"><i class="fa-solid {{ $t['icon'] }}"></i></span>
          </div>
          <div>
            <h3 style="font-family:var(--head);font-size:1.08rem;color:var(--black);margin-bottom:0.35rem;">{{ $t['title'] }}</h3>
            <p style="color:var(--muted);font-size:0.92rem;line-height:1.6;">{{ $t['text'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section section-off" id="refund-policy">
  <div class="container">
    <div class="sec-head center reveal">
      <span class="eyebrow">Refund Policy</span>
      <h2 class="sec-title">7-hour refund eligibility.</h2>
      <p class="sec-desc">Refunds are available only when confirmed to be entirely on Mine X Hosting's side and requested within 7 hours of the original purchase.</p>
    </div>

    <div class="grid-2" style="align-items:stretch;">
      <div class="card card-pad reveal" style="border-top:4px solid var(--black);">
        <span class="badge badge-black" style="margin-bottom:0.9rem;"><i class="fa-solid fa-circle-check"></i> ELIGIBLE FOR REFUND</span>
        <h3 style="font-family:var(--head);font-size:1.3rem;color:var(--black);margin-bottom:0.75rem;">When refunds are approved</h3>
        <p style="color:var(--muted);font-size:0.92rem;margin-bottom:1rem;">Both of the following requirements must be met for any refund request to be reviewed and approved:</p>
        <ul class="plan-spec-list" style="margin:0;border-bottom:none;">
          <li style="align-items:flex-start;"><i class="fa-solid fa-check" style="margin-top:4px;color:var(--black);"></i><span>The issue is confirmed to be <strong>entirely on Mine X Hosting's side</strong> — such as service not being delivered, unrecoverable hardware failure, or inability to provide the purchased service.</span></li>
          <li style="align-items:flex-start;"><i class="fa-solid fa-clock" style="margin-top:4px;color:var(--red);"></i><span>The refund request is submitted <strong>within 7 hours</strong> of the original purchase timestamp.</span></li>
        </ul>
      </div>

      <div class="card card-pad reveal d-1" style="border-top:4px solid var(--red);">
        <span class="badge badge-red" style="margin-bottom:0.9rem;"><i class="fa-solid fa-circle-xmark"></i> NON-REFUNDABLE</span>
        <h3 style="font-family:var(--head);font-size:1.3rem;color:var(--black);margin-bottom:0.75rem;">No refunds will be issued for</h3>
        <ul class="plan-spec-list" style="margin:0;border-bottom:none;">
          <li style="align-items:flex-start;"><i class="fa-solid fa-xmark" style="margin-top:4px;"></i><span>User mistakes or misconfiguration.</span></li>
          <li style="align-items:flex-start;"><i class="fa-solid fa-xmark" style="margin-top:4px;"></i><span>Plan upgrades, downgrades, or change of mind.</span></li>
          <li style="align-items:flex-start;"><i class="fa-solid fa-xmark" style="margin-top:4px;"></i><span>User-requested cancellations.</span></li>
          <li style="align-items:flex-start;"><i class="fa-solid fa-xmark" style="margin-top:4px;"></i><span>Third-party software or plugin issues.</span></li>
          <li style="align-items:flex-start;"><i class="fa-solid fa-xmark" style="margin-top:4px;"></i><span>Promotional, discounted, giveaway, or special offer services.</span></li>
          <li style="align-items:flex-start;"><i class="fa-solid fa-xmark" style="margin-top:4px;"></i><span>Temporary technical issues that are resolved by our support team within a reasonable timeframe.</span></li>
        </ul>
      </div>
    </div>

    <div class="card card-pad reveal" style="margin-top:1.75rem;background:var(--red-tint);border:1.5px solid var(--red);border-left-width:6px;">
      <div style="display:flex;gap:1rem;align-items:flex-start;">
        <span style="width:42px;height:42px;border-radius:8px;background:var(--red);color:#fff;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.1rem;"><i class="fa-solid fa-triangle-exclamation"></i></span>
        <div>
          <h3 style="font-family:var(--head);font-size:1.15rem;color:#7f1d1d;margin-bottom:0.35rem;">Chargebacks &amp; Payment Disputes</h3>
          <p style="color:#7f1d1d;font-size:0.93rem;line-height:1.6;">Chargebacks or payment disputes made without first contacting our support team will result in the <strong>immediate suspension or termination of all services and accounts</strong>.</p>
        </div>
      </div>
    </div>

    <div class="card card-pad reveal" style="margin-top:1.75rem;background:var(--black);color:#fff;border-color:var(--black);text-align:center;padding:2.75rem 1.75rem;">
      <span class="badge badge-red" style="margin-bottom:0.9rem;">ACKNOWLEDGMENT</span>
      <h3 style="font-family:var(--head);font-size:1.5rem;margin-bottom:0.65rem;color:#fff;">Thank you for choosing Mine X Hosting.</h3>
      <p style="color:rgba(255,255,255,0.74);max-width:720px;margin:0 auto 1.75rem;font-size:0.95rem;line-height:1.65;">
        By purchasing or using any Mine X Hosting service, you acknowledge that you have read, understood, and agreed to these Terms of Service and Refund Policy. We are committed to providing reliable, high-performance hosting backed by fair policies and responsive support.
      </p>
      <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
        <a href="{{ route('tickets.create', ['department' => 'Refund', 'subject' => 'Refund Request']) }}" class="btn btn-red btn-lg"><i class="fa-solid fa-ticket"></i> Open Refund Ticket</a>
        <a href="https://discord.gg/arsJRs8GpW" target="_blank" rel="noopener noreferrer" class="btn btn-outline-white btn-lg"><i class="fa-brands fa-discord"></i> Discord Support</a>
      </div>
    </div>
  </div>
</section>
@endsection
