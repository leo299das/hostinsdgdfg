@extends('layouts.app')
@section('title', 'Support Center — Mine X Hosting')

@section('content')
<section class="page-head">
  <img src="{{ asset('images/it-support-team.jpg') }}" alt="Support Team" class="bg">
  <div class="scrim"></div>
  <div class="container">
    <span class="eyebrow">24/7 Operations</span>
    <h1>Support <span>Center.</span></h1>
    <p>Open a tracked ticket inside your Client Portal, ask Xylee AI for instant sizing help, or reach us on Discord.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div class="reveal">
      <span class="eyebrow">Frequently Asked</span>
      <h2 class="sec-title" style="margin-bottom:1.5rem;">Quick answers.</h2>
      @foreach([
        ['q' => 'How do I receive my Pterodactyl panel login?', 'a' => 'After your invoice payment is verified via FamPay/UPI, our administrators manually create your server in Pterodactyl and publish your Panel URL, Username, IP, and Port inside Dashboard → My Services.'],
        ['q' => 'How does FamPay UPI payment work?', 'a' => 'Place an order to generate an invoice, scan the live QR code (or tap Open FamPay / UPI), submit your 12-digit UTR reference ID and optional screenshot, and our finance team approves it shortly.'],
        ['q' => 'What is the refund window?', 'a' => 'Refunds are acceptable within 7 hours of original purchase only if the issue is confirmed to be entirely on Mine X Hosting’s side.'],
      ] as $f)
        <div class="faq-item">
          <button type="button" class="faq-q">{{ $f['q'] }} <i class="fa-solid fa-plus"></i></button>
          <div class="faq-a"><div class="faq-a-inner">{{ $f['a'] }}</div></div>
        </div>
      @endforeach
      <div style="margin-top:2rem;display:flex;gap:10px;flex-wrap:wrap;">
        <a href="{{ route('tickets.create') }}" class="btn btn-red"><i class="fa-solid fa-ticket"></i> Open Support Ticket</a>
        <a href="https://discord.gg/arsJRs8GpW" target="_blank" rel="noopener noreferrer" class="btn btn-black"><i class="fa-brands fa-discord"></i> Discord Support</a>
      </div>
    </div>

    <form action="{{ route('contact.submit') }}" method="POST" class="card card-pad reveal d-1">
      @csrf
      <h3 style="font-family:var(--head);font-size:1.3rem;margin-bottom:1rem;">Send a Message</h3>
      <div class="form-group"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required value="{{ old('name') }}"></div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required value="{{ old('email') }}"></div>
      <div class="form-group"><label class="form-label">Subject</label><input type="text" name="subject" class="form-control" required value="{{ old('subject') }}"></div>
      <div class="form-group"><label class="form-label">Message</label><textarea name="message" rows="4" class="form-control" required>{{ old('message') }}</textarea></div>
      <button type="submit" class="btn btn-red" style="width:100%;">Submit Message</button>
    </form>
  </div>
</section>
@endsection
