/* Theme-wide behaviour: mobile menu, form helpers, and GSAP section reveals.
 * The homepage scroll-story hero lives in assets/js/pages/front-page.js (GSAP ScrollTrigger).
 */
(function () {
  const ABB = window.ABB = window.ABB || {};

  // ---- helpers used by the form scripts
  ABB.formData = form => {
    const o = {};
    new FormData(form).forEach((v, k) => { o[k] = k in o ? [].concat(o[k], v) : v; });
    return o;
  };
  ABB.send = (action, data) => {
    const fd = new FormData();
    fd.append('action', action);
    Object.entries(data).forEach(([k, v]) => Array.isArray(v) ? v.forEach(x => fd.append(k + '[]', x)) : fd.append(k, v));
    return fetch(ABB.ajax, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(r => r.json())
      .catch(() => ({ ok: false, message: 'Sorry, that did not go through. Please call us on 1300 710 863.' }));
  };

  // ---- Booking modal: any link to the Calendly page opens in our own branded modal (no redirect).
  const CAL = 'https://calendly.com/jacquicubis/chat-with-jacqui';
  const calCss = '#abb-cal{position:fixed;inset:0;z-index:99999;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(10,12,16,.62);backdrop-filter:blur(4px)}'
    + '#abb-cal.open{display:flex}'
    + '#abb-cal .abb-cal-panel{position:relative;width:100%;max-width:1020px;height:min(92vh,780px);background:#fff;border-radius:24px;overflow:hidden;box-shadow:0 30px 80px rgba(0,0,0,.35);display:flex;flex-direction:column}'
    + '#abb-cal .abb-cal-bar{flex:none;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 20px;background:#0a0c10;color:#fff}'
    + '#abb-cal .abb-cal-bar b{font-weight:600;font-size:16px}#abb-cal .abb-cal-bar span{opacity:.7;font-size:13px;margin-left:8px}'
    + '#abb-cal button{width:36px;height:36px;border-radius:999px;border:0;background:#0cb4da;color:#0a0c10;font-size:22px;line-height:1;cursor:pointer;display:grid;place-items:center}'
    + '#abb-cal button:hover{background:#fff}'
    + '#abb-cal .abb-cal-body{position:relative;flex:1;min-height:0;background:#fff}'
    + '#abb-cal .abb-cal-load{position:absolute;inset:0;display:grid;place-items:center;color:#667;font-size:15px}'
    + '#abb-cal iframe{position:relative;width:100%;height:100%;border:0;display:block}'
    + '@media(max-width:640px){#abb-cal{padding:0}#abb-cal .abb-cal-panel{height:100%;border-radius:0}}';
  let calEl, calLast;
  const calBuild = () => {
    const st = document.createElement('style'); st.textContent = calCss; document.head.appendChild(st);
    calEl = document.createElement('div'); calEl.id = 'abb-cal'; calEl.setAttribute('role', 'dialog'); calEl.setAttribute('aria-modal', 'true'); calEl.setAttribute('aria-label', 'Book a free clarity chat');
    calEl.innerHTML = '<div class="abb-cal-panel"><div class="abb-cal-bar"><div><b>Book a free clarity chat</b><span>15 min with Jacqui</span></div><button type="button" aria-label="Close booking">&times;</button></div><div class="abb-cal-body"><div class="abb-cal-load">Loading available times&hellip;</div></div></div>';
    document.body.appendChild(calEl);
    calEl.addEventListener('click', e => { if (e.target === calEl || e.target.closest('button')) calClose(); });
  };
  const calClose = () => { calEl.classList.remove('open'); document.documentElement.style.overflow = ''; const f = calEl.querySelector('iframe'); if (f) f.remove(); if (calLast) calLast.focus(); };
  const calOpen = a => {
    if (!calEl) calBuild();
    calLast = a;
    const f = document.createElement('iframe');
    f.title = 'Book a free clarity chat with Jacqui';
    f.src = CAL + '?embed_domain=' + location.hostname + '&embed_type=Inline&hide_event_type_details=1&hide_gdpr_banner=1&primary_color=0cb4da';
    calEl.querySelector('.abb-cal-body').appendChild(f);
    calEl.classList.add('open'); document.documentElement.style.overflow = 'hidden';
    calEl.querySelector('button').focus();
  };
  document.addEventListener('click', e => {
    const a = e.target.closest && e.target.closest('a[href^="https://calendly.com/jacquicubis"]');
    if (!a || e.defaultPrevented || e.button || e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault(); calOpen(a);
  });
  addEventListener('keydown', e => { if (e.key === 'Escape' && calEl && calEl.classList.contains('open')) calClose(); });

  // ---- mobile menu
  const mb = document.getElementById('menuBtn'), mn = document.getElementById('mobileNav');
  if (mb && mn) {
    mb.addEventListener('click', () => { const open = mn.classList.toggle('hidden') === false; mb.setAttribute('aria-expanded', open); mb.setAttribute('aria-label', open ? 'Close menu' : 'Open menu'); });
    mn.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { mn.classList.add('hidden'); mb.setAttribute('aria-expanded', false); }));
    addEventListener('keydown', e => { if (e.key === 'Escape' && !mn.classList.contains('hidden')) { mn.classList.add('hidden'); mb.setAttribute('aria-expanded', false); mb.focus(); } });
  }

  // ---- GSAP scroll animations (the house way: see README "Future scroll animations")
  // Put data-gsap on any element in a template and it animates once as it scrolls in:
  //   data-gsap="fade-up | fade-in | fade-left | fade-right | scale-in | stagger"
  //   optional: data-gsap-delay="0.2"  data-gsap-duration="0.8"  data-gsap-stagger="0.1"  data-gsap-start="top 85%"
  // "stagger" animates the element's direct children one after another.
  // For anything bigger (pinned sections, timelines) write a GSAP timeline in assets/js/pages/<slug>.js,
  // as the homepage hero does. Always inside gsap.matchMedia() so reduced-motion visitors are skipped.
  const root = document.documentElement;
  function start() {
    if (!window.gsap || !window.ScrollTrigger) { root.classList.remove('gsap-pending'); return; }
    gsap.registerPlugin(ScrollTrigger);
    const presets = {
      'fade-up': { y: 32 }, 'fade-in': {}, 'fade-left': { x: -40 }, 'fade-right': { x: 40 }, 'scale-in': { scale: 0.92 }, 'stagger': { y: 28 }
    };
    gsap.matchMedia().add('(prefers-reduced-motion: no-preference)', () => {
      // headings and eyebrows get a gentle fade-up by default (not inside the pinned hero, tabs or pop-ups)
      gsap.utils.toArray('main section:not(#story) h2:not([data-gsap]), main section:not(#story) .eyebrow:not([data-gsap])')
        .filter(el => !el.closest('[role=tabpanel], details, dialog, [data-gsap]'))
        .forEach(el => el.setAttribute('data-gsap', 'fade-up'));

      gsap.utils.toArray('[data-gsap]').forEach(el => {
        const kind = el.dataset.gsap, from = presets[kind] || presets['fade-up'];
        const targets = kind === 'stagger' ? el.children : el;
        gsap.from(targets, {
          ...from, autoAlpha: 0, ease: 'power2.out',
          duration: parseFloat(el.dataset.gsapDuration || 0.7),
          delay: parseFloat(el.dataset.gsapDelay || 0),
          stagger: kind === 'stagger' ? parseFloat(el.dataset.gsapStagger || 0.1) : 0,
          scrollTrigger: { trigger: el, start: el.dataset.gsapStart || 'top 88%', once: true }
        });
      });
    });
    root.classList.remove('gsap-pending');
    // images and fonts change page height: tell ScrollTrigger once everything has loaded
    addEventListener('load', () => ScrollTrigger.refresh());
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();
