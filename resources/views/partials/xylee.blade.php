<!-- XYLEE AI ASSISTANT WIDGET (White / Red / Black IT Theme) -->
<button type="button" id="xylee-fab" class="xylee-fab" aria-label="Chat with Xylee AI">
  <img src="{{ asset('images/minex-logo.webp') }}" alt="Xylee AI" width="36" height="36" decoding="async">
  <span class="xylee-fab-label">Ask <strong>Xylee</strong></span>
  <span class="xylee-dot" aria-hidden="true"></span>
</button>

<div id="xylee-window" class="xylee-window" aria-hidden="true">
  <div class="xylee-head">
    <div style="display:flex;align-items:center;gap:10px;">
      <img src="{{ asset('images/minex-logo.webp') }}" alt="Xylee" width="36" height="36" decoding="async" style="width:36px;height:36px;border-radius:8px;object-fit:contain;padding:2px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.2);">
      <div>
        <strong style="display:block;font-family:var(--head);font-size:0.95rem;color:#fff;line-height:1.1;">Xylee AI</strong>
        <small style="font-family:var(--mono);font-size:0.65rem;color:rgba(255,255,255,0.68);display:flex;align-items:center;gap:5px;"><span class="pulse-red" style="width:6px;height:6px;"></span> Mine X Hosting Assistant</small>
      </div>
    </div>
    <button type="button" id="xylee-close" aria-label="Close Xylee" style="background:transparent;border:1px solid rgba(255,255,255,0.22);color:#fff;width:30px;height:30px;border-radius:6px;cursor:pointer;"><i class="fa-solid fa-xmark"></i></button>
  </div>

  <div class="xylee-messages" id="xylee-messages">
    <div class="xylee-msg bot">
      Hey! I'm <strong>Xylee</strong>, your Mine X Hosting AI assistant. Ask me to size your Minecraft server, explain FamPay checkout, check the 7-hour refund policy, find promo codes, or inspect your live account!
    </div>
  </div>

  <div class="xylee-chips">
    <button type="button" class="xylee-chip" data-prompt="Creator Engagement program">Creator Engagement</button>
    <button type="button" class="xylee-chip" data-prompt="Recommend a plan for 30 players with mods">30 players + mods</button>
    <button type="button" class="xylee-chip" data-prompt="What is the refund policy and TOS?">7h Refund &amp; TOS</button>
    <button type="button" class="xylee-chip" data-prompt="Active promo codes?">Promo codes</button>
  </div>

  <form id="xylee-form" class="xylee-form" data-url="{{ route('xylee.chat') }}" data-csrf="{{ csrf_token() }}">
    <input type="text" id="xylee-input" placeholder="Ask Xylee anything..." autocomplete="off" required>
    <button type="submit" aria-label="Send"><i class="fa-solid fa-paper-plane"></i></button>
  </form>
</div>
