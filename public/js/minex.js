(() => {
  'use strict';

  document.addEventListener('DOMContentLoaded', () => {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Navbar shadow, scroll progress rail & subtle hero image parallax
    const nav = document.querySelector('.navbar');
    const prog = document.getElementById('mx-progress');
    const heroBg = document.querySelector('.hero-bg');
    window.addEventListener('scroll', () => {
      const y = window.scrollY;
      nav?.classList.toggle('scrolled', y > 16);
      if (prog) {
        const d = document.documentElement.scrollHeight - window.innerHeight;
        prog.style.width = `${d > 0 ? Math.min(100, (y / d) * 100) : 0}%`;
      }
      if (heroBg && !reduced && y < 900) {
        heroBg.style.transform = `translateY(${y * 0.22}px) scale(1.06)`;
      }
    }, { passive: true });

    // Mobile drawer
    document.getElementById('menu-open')?.addEventListener('click', () => {
      document.getElementById('mobile-drawer')?.classList.add('open');
      document.body.style.overflow = 'hidden';
    });
    document.getElementById('menu-close')?.addEventListener('click', () => {
      document.getElementById('mobile-drawer')?.classList.remove('open');
      document.body.style.overflow = '';
    });

    // Portal mobile sidebar
    const portalSide = document.getElementById('portal-side');
    const closePortalSide = () => {
      portalSide?.classList.remove('mobile-open');
      document.body.style.overflow = '';
    };
    document.getElementById('portal-menu-open')?.addEventListener('click', () => {
      portalSide?.classList.add('mobile-open');
      document.body.style.overflow = 'hidden';
    });
    document.getElementById('portal-menu-close')?.addEventListener('click', closePortalSide);
    portalSide?.querySelectorAll('a').forEach((a) => a.addEventListener('click', closePortalSide));

    // Auto-staggered scroll reveals
    const reveals = document.querySelectorAll('.reveal');
    reveals.forEach((el, i) => {
      if (!el.classList.contains('d-1') && !el.classList.contains('d-2') && !el.classList.contains('d-3')) {
        el.style.transitionDelay = `${(i % 4) * 65}ms`;
      }
    });
    const obs = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
      });
    }, { threshold: 0.08 });
    reveals.forEach((el) => obs.observe(el));

    // Animated Kharchify bars
    document.querySelectorAll('.anim-bar[data-width]').forEach((bar) => {
      setTimeout(() => { bar.style.width = bar.dataset.width; }, 160);
    });

    // Hero rotating IT tagline
    const rot = document.getElementById('hero-rotator');
    if (rot && !reduced) {
      const phrases = [
        'Enterprise Game & Cloud Infrastructure',
        'Role-Based Billing & Kharchify Budgeting',
        'Manual Pterodactyl Provisioning Control',
        '24/7 Tracked Client Support Tickets',
      ];
      let pi = 0, ci = phrases[0].length, del = true;
      const tick = () => {
        const text = phrases[pi];
        if (!del) {
          ci++;
          rot.textContent = text.slice(0, ci);
          if (ci === text.length) { del = true; return setTimeout(tick, 2100); }
        } else {
          ci--;
          rot.textContent = text.slice(0, ci);
          if (ci === 0) { del = false; pi = (pi + 1) % phrases.length; }
        }
        setTimeout(tick, del ? 24 : 46);
      };
      setTimeout(tick, 2000);
    }

    // Animated KPI counters
    const cObs = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        const el = e.target;
        const tgt = parseFloat(el.dataset.count);
        const dec = parseInt(el.dataset.decimals || '0', 10);
        const pre = el.dataset.prefix || '';
        const suf = el.dataset.suffix || '';
        const start = performance.now();
        const run = (now) => {
          const t = Math.min(1, (now - start) / 1100);
          const ease = 1 - Math.pow(1 - t, 3);
          const val = tgt * ease;
          const formatted = dec > 0 ? val.toFixed(dec) : Math.round(val).toLocaleString('en-IN');
          el.innerHTML = `${pre}${formatted}<span>${suf}</span>`;
          if (t < 1) requestAnimationFrame(run);
        };
        requestAnimationFrame(run);
        cObs.unobserve(el);
      });
    }, { threshold: 0.4 });
    document.querySelectorAll('[data-count]').forEach((el) => cObs.observe(el));

    // Smooth tab switching
    document.querySelectorAll('[data-tab-target]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const g = btn.dataset.tabGroup;
        document.querySelectorAll(`[data-tab-group="${g}"]`).forEach((b) => b.classList.toggle('active', b === btn));
        document.querySelectorAll(`[data-tab-panel="${g}"]`).forEach((p) => {
          const show = p.id === btn.dataset.tabTarget;
          p.style.display = show ? '' : 'none';
          if (show && !reduced) {
            p.animate([{ opacity: 0, transform: 'translateY(10px)' }, { opacity: 1, transform: 'translateY(0)' }], { duration: 280, easing: 'ease-out' });
          }
        });
      });
    });

    // FAQ accordion
    document.querySelectorAll('.faq-q').forEach((q) => {
      q.addEventListener('click', () => {
        const it = q.closest('.faq-item'), a = it.querySelector('.faq-a');
        a.style.maxHeight = it.classList.toggle('open') ? `${a.scrollHeight}px` : '0px';
      });
    });

    // Order configurator dynamic total
    const cycleSelect = document.getElementById('cfg-cycle');
    const totalEl = document.getElementById('cfg-total');
    if (cycleSelect && totalEl) {
      const updateTotal = () => {
        const opt = cycleSelect.options[cycleSelect.selectedIndex];
        totalEl.textContent = '₹' + Number(opt.dataset.price).toLocaleString('en-IN');
      };
      cycleSelect.addEventListener('change', updateTotal);
      updateTotal();
    }

    // Minecraft Video Showcase lazy YouTube loader
    document.querySelectorAll('.mc-video-card[data-yt]').forEach((card) => {
      card.addEventListener('click', () => {
        const id = card.dataset.yt;
        const frame = card.querySelector('.mc-video-frame');
        if (!id || !frame || frame.querySelector('iframe')) return;
        const iframe = document.createElement('iframe');
        iframe.src = `https://www.youtube-nocookie.com/embed/${encodeURIComponent(id)}?autoplay=1&rel=0`;
        iframe.title = card.querySelector('h3')?.textContent?.trim() || 'Minecraft Video';
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
        iframe.allowFullscreen = true;
        frame.innerHTML = '';
        frame.appendChild(iframe);
      });
    });

    // Subtle 3D tilt on hover devices
    if (!reduced && window.matchMedia('(hover: hover)').matches) {
      document.querySelectorAll('.plan-card, .mc-video-card').forEach((card) => {
        card.classList.add('mx-tilt');
        card.addEventListener('mousemove', (e) => {
          if (card.querySelector('iframe')) return;
          const r = card.getBoundingClientRect();
          const x = (e.clientX - r.left) / r.width - 0.5;
          const y = (e.clientY - r.top) / r.height - 0.5;
          card.style.transform = `perspective(900px) rotateX(${(-y * 3.5).toFixed(2)}deg) rotateY(${(x * 3.5).toFixed(2)}deg) translateY(-4px)`;
        });
        card.addEventListener('mouseleave', () => { card.style.transform = ''; });
      });
    }

    // Hero monochrome white/red particle canvas
    const canvas = document.getElementById('mx-hero-canvas');
    if (canvas && !reduced) {
      const ctx = canvas.getContext('2d');
      let w = 0, h = 0, rafId = null;
      const pts = [];
      const resize = () => {
        const rect = canvas.parentElement.getBoundingClientRect();
        w = canvas.width = Math.max(300, Math.floor(rect.width));
        h = canvas.height = Math.max(300, Math.floor(rect.height));
      };
      resize();
      window.addEventListener('resize', resize, { passive: true });
      for (let i = 0; i < 38; i++) {
        pts.push({ x: Math.random() * w, y: Math.random() * h, vx: (Math.random() - 0.5) * 0.45, vy: (Math.random() - 0.5) * 0.45, red: i % 4 === 0 });
      }
      const draw = () => {
        ctx.clearRect(0, 0, w, h);
        for (let i = 0; i < pts.length; i++) {
          const p = pts[i];
          p.x += p.vx; p.y += p.vy;
          if (p.x < 0 || p.x > w) p.vx *= -1;
          if (p.y < 0 || p.y > h) p.vy *= -1;
          for (let j = i + 1; j < pts.length; j++) {
            const q = pts[j];
            const dist = Math.hypot(p.x - q.x, p.y - q.y);
            if (dist < 135) {
              const alpha = (1 - dist / 135) * 0.24;
              ctx.strokeStyle = (p.red || q.red) ? `rgba(204,0,0,${alpha})` : `rgba(255,255,255,${alpha * 0.7})`;
              ctx.lineWidth = 1;
              ctx.beginPath(); ctx.moveTo(p.x, p.y); ctx.lineTo(q.x, q.y); ctx.stroke();
            }
          }
          ctx.fillStyle = p.red ? 'rgba(204,0,0,0.85)' : 'rgba(255,255,255,0.6)';
          ctx.beginPath(); ctx.arc(p.x, p.y, p.red ? 2.2 : 1.5, 0, Math.PI * 2); ctx.fill();
        }
        rafId = requestAnimationFrame(draw);
      };
      draw();
      window.addEventListener('beforeunload', () => { if (rafId) cancelAnimationFrame(rafId); });
    }

    // Xylee AI Chatbot
    const fab = document.getElementById('xylee-fab');
    const win = document.getElementById('xylee-window');
    const closeBtn = document.getElementById('xylee-close');
    const form = document.getElementById('xylee-form');
    const input = document.getElementById('xylee-input');
    const list = document.getElementById('xylee-messages');
    const STORE_KEY = 'minex_xylee_history_v1';

    if (fab && win && form && input && list) {
      const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
      const fmt = (text) => esc(text)
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/\*(.+?)\*/g, '<em>$1</em>')
        .replace(/`([^`]+)`/g, '<code>$1</code>')
        .replace(/\n/g, '<br>');
      const loadHistory = () => { try { return JSON.parse(sessionStorage.getItem(STORE_KEY) || '[]'); } catch { return []; } };
      const saveHistory = (items) => { try { sessionStorage.setItem(STORE_KEY, JSON.stringify(items.slice(-24))); } catch {} };

      const renderMsg = (role, text, links = []) => {
        const el = document.createElement('div');
        el.className = `xylee-msg ${role}`;
        el.innerHTML = role === 'bot' ? fmt(text) : esc(text);
        if (role === 'bot' && Array.isArray(links) && links.length) {
          const row = document.createElement('div');
          row.className = 'xylee-msg-links';
          links.forEach((lnk) => {
            if (!lnk || !lnk.url) return;
            const a = document.createElement('a');
            a.className = 'xylee-msg-link';
            a.href = lnk.url;
            a.textContent = lnk.label || 'Open';
            row.appendChild(a);
          });
          el.appendChild(row);
        }
        list.appendChild(el);
        list.scrollTop = list.scrollHeight;
        return el;
      };

      loadHistory().forEach((m) => renderMsg(m.role, m.text, m.links || []));

      const toggleWin = (open) => {
        const willOpen = typeof open === 'boolean' ? open : !win.classList.contains('open');
        win.classList.toggle('open', willOpen);
        win.setAttribute('aria-hidden', String(!willOpen));
        if (willOpen) setTimeout(() => input.focus(), 140);
      };

      fab.addEventListener('click', () => toggleWin());
      closeBtn?.addEventListener('click', () => toggleWin(false));
      document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && win.classList.contains('open')) toggleWin(false); });

      const sendPrompt = async (message) => {
        const clean = message.trim();
        if (!clean) return;
        const submitBtn = form.querySelector('button[type="submit"]');
        renderMsg('user', clean);
        const h = loadHistory(); h.push({ role: 'user', text: clean }); saveHistory(h);

        input.value = ''; input.disabled = true;
        if (submitBtn) submitBtn.disabled = true;

        const typing = document.createElement('div');
        typing.className = 'xylee-msg bot';
        typing.innerHTML = '<div class="xylee-typing"><span></span><span></span><span></span></div>';
        list.appendChild(typing);
        list.scrollTop = list.scrollHeight;

        try {
          const res = await fetch(form.dataset.url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': form.dataset.csrf || '' },
            body: JSON.stringify({ message: clean }),
          });
          const data = await res.json();
          typing.remove();
          const reply = data.reply || 'Sorry, I could not generate a response right now. Please try again.';
          const links = Array.isArray(data.links) ? data.links : [];
          renderMsg('bot', reply, links);
          const h2 = loadHistory(); h2.push({ role: 'bot', text: reply, links }); saveHistory(h2);
        } catch {
          typing.remove();
          renderMsg('bot', 'Connection error while reaching **Xylee**. Please refresh and try again.');
        } finally {
          input.disabled = false;
          if (submitBtn) submitBtn.disabled = false;
          input.focus();
        }
      };

      form.addEventListener('submit', (e) => { e.preventDefault(); sendPrompt(input.value); });
      document.querySelectorAll('.xylee-chip[data-prompt]').forEach((chip) => {
        chip.addEventListener('click', () => { toggleWin(true); sendPrompt(chip.dataset.prompt); });
      });
    }
  });
})();
