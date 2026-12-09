/* Newsletter: the footer form on every page, plus a small slide-in on articles and guides.
 *
 * Slide-in rules (gentle on purpose):
 *  - only on pages with <body data-newsletter-popup> (blog posts and guides)
 *  - appears once the reader is 60% through the article, never on arrival
 *  - a corner card on desktop, a slim bar on phones: it never covers what they are reading
 *  - closed: not shown again for 30 days; subscribed: never shown again
 * On WordPress the forms post to the existing Mailchimp list.
 */
(function () {
  const KEY = 'abb-newsletter';
  const get = () => { try { return JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) { return {}; } };
  const set = v => { try { localStorage.setItem(KEY, JSON.stringify(Object.assign(get(), v))); } catch (e) {} };
  const DAY = 864e5;

  function handle(form) {
    form.addEventListener('submit', ev => {
      ev.preventDefault();
      const msg = form.querySelector('[data-msg]');
      const email = form.querySelector('input[type=email]').value;
      if (!/^\S+@\S+\.\S+$/.test(email)) { msg.textContent = 'Please enter a valid email.'; return; }
      msg.textContent = 'Subscribing...';
      ABB.send('abb_newsletter', { email, website: form.querySelector('[name=website]')?.value || '' }).then(r => {
        msg.textContent = r.message;
        if (r.ok) { set({ subscribed: true }); setTimeout(() => document.getElementById('nlSlide')?.remove(), 2500); }
      });
    });
  }
  document.querySelectorAll('form[data-newsletter]').forEach(handle);

  if (!document.body.hasAttribute('data-newsletter-popup')) return;
  const s = get();
  if (s.subscribed || (s.closedAt && Date.now() - s.closedAt < 30 * DAY)) return;

  const box = document.createElement('aside');
  box.id = 'nlSlide';
  box.setAttribute('aria-label', 'Newsletter sign-up');
  box.className = 'fixed z-50 bottom-0 inset-x-0 sm:inset-x-auto sm:bottom-6 sm:right-6 sm:w-[23rem] translate-y-full opacity-0 transition duration-500 rounded-t-3xl sm:rounded-3xl bg-ink text-white p-5 sm:p-6 shadow-2xl';
  box.innerHTML = `
    <button type="button" class="absolute right-3 top-3 grid h-9 w-9 place-items-center rounded-full hover:bg-white/10" aria-label="Close">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
    <p class="font-display font-semibold text-xl pr-8">Enjoying this? Get the next one by email.</p>
    <p class="mt-1 text-sm text-white/70 hidden sm:block">One or two plain-English articles a week, and a heads-up when ATO rules change.</p>
    <form data-newsletter class="mt-3 flex gap-2" novalidate>
      <label class="sr-only" for="nlEmail">Email</label>
      <input id="nlEmail" type="email" required placeholder="you@business.com.au" class="min-w-0 flex-1 rounded-full bg-white px-4 py-2.5 text-ink outline-none">
      <button class="shrink-0 rounded-full bg-brand text-ink px-4 py-2.5 font-semibold hover:bg-white">Subscribe</button>
    </form>
    <p data-msg class="mt-2 text-xs text-white/70" role="status"></p>`;
  box.querySelector('form').appendChild(box.querySelector('[data-msg]'));
  document.body.appendChild(box);
  handle(box.querySelector('form'));
  box.querySelector('button[aria-label=Close]').addEventListener('click', () => { set({ closedAt: Date.now() }); box.remove(); });

  const article = document.querySelector('article') || document.querySelector('main');
  const onScroll = () => {
    const r = article.getBoundingClientRect();
    const read = (innerHeight - r.top) / r.height;
    if (read >= 0.6) {
      box.classList.remove('translate-y-full', 'opacity-0');
      removeEventListener('scroll', onScroll);
    }
  };
  addEventListener('scroll', onScroll, { passive: true });
})();
