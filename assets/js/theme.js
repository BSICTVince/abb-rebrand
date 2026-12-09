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
