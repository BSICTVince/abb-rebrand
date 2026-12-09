/* Google reviews for every page.
 *
 * Source of truth is the Google Business Profile, via the Trustindex "Widgets for Google Reviews" plugin.
 * On WordPress, put the plugin's shortcode inside a hidden holder on any page that shows reviews:
 *   <div id="ti-source" hidden>[trustindex no-registration=google]</div>
 * This script reads that widget. Nothing about a review is typed into the page: if a review is
 * removed from Google, every place that quotes it disappears on the next sync.
 *
 * Mark-up:
 *   <figure data-review="Reviewer Name" data-excerpt="a phrase from the review" hidden>
 *     <div data-review-stars></div>
 *     <blockquote data-review-text></blockquote>
 *     <span data-review-name></span> <span data-review-date></span> <a data-review-link>Google review</a>
 *   </figure>
 *   data-excerpt picks the sentence that contains the phrase (shown word for word);
 *   leave it off to show the whole review. data-review-highlight="phrase" colours part of the sentence.
 *   <span data-review-count>Google reviews</span> becomes "12 Google reviews".
 *
 * The static preview has no WordPress, so it falls back to a snapshot (reviews-snapshot.json),
 * copied from the live widget. The snapshot is never used when the widget is on the page.
 */
(function () {
  // TODO: replace with the direct link to the Google Business Profile reviews
  const GBP_URL = 'https://www.google.com/search?q=About+Business+Bookkeeping+Wyong+reviews';
  const norm = s => String(s).replace(/[’‘]/g, "'").replace(/\s+/g, ' ').trim();
  let cache;

  function fromWidget() {
    const box = document.getElementById('ti-source');
    const items = box ? [...box.querySelectorAll('.ti-review-item')] : [];
    if (!items.length) return null;
    const seen = new Set();
    const list = items.map(el => ({
      name: el.querySelector('.ti-name')?.textContent.trim(),
      date: el.dataset.time ? new Date(+el.dataset.time * 1000).toISOString().slice(0, 7) : '',
      avatar: el.querySelector('.ti-profile-img img')?.src,
      stars: [...el.querySelectorAll('img.ti-star')].filter(i => /\/f\.svg/.test(i.src)).length || 5,
      text: norm(el.querySelector('.ti-review-content, .ti-review-text-container')?.textContent || '')
    })).filter(r => r.name && r.text && !seen.has(r.name + r.text) && seen.add(r.name + r.text));
    return { live: true, count: (box.textContent.match(/(\d+)\s+Google reviews/) || [])[1] || null, list };
  }

  function load() {
    if (cache) return cache;
    cache = (async () => {
      const j = document.getElementById('abb-reviews');
      if (j) { try { const d = JSON.parse(j.textContent); if (d.list.length) return d; } catch (e) {} }
      const live = fromWidget();
      if (live) return live;
      return { live: false, count: null, list: [] };
    })();
    return cache;
  }

  // the full sentence that contains the phrase, word for word from the review
  function sentenceWith(text, phrase) {
    text = norm(text);
    if (!phrase) return text;
    const i = text.toLowerCase().indexOf(norm(phrase).toLowerCase());
    if (i < 0) return null;
    const before = text.slice(0, i), after = text.slice(i);
    const start = Math.max(before.lastIndexOf('. '), before.lastIndexOf('! '), before.lastIndexOf('? '));
    const end = after.search(/[.!?](\s|$)/);
    return text.slice(start < 0 ? 0 : start + 2, end < 0 ? text.length : i + end + 1).trim();
  }

  const esc = s => String(s).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
  const fmt = d => d ? new Date(d + '-01').toLocaleDateString('en-AU', { month: 'short', year: 'numeric' }) : '';

  async function fill(root = document) {
    const { count, list } = await load();
    root.querySelectorAll('[data-review]').forEach(el => {
      const r = list.find(x => x.name.toLowerCase() === el.dataset.review.toLowerCase());
      const quote = r && sentenceWith(r.text, el.dataset.excerpt);
      if (!quote) { el.remove(); return; }            // not on Google (any more): show nothing
      const t = el.querySelector('[data-review-text]');
      if (t) {
        let h = esc('“' + quote + '”');
        const hi = el.dataset.reviewHighlight;
        if (hi) h = h.replace(esc(hi), `<span class="text-brand">${esc(hi)}</span>`);
        t.innerHTML = h;
      }
      el.querySelectorAll('[data-review-name]').forEach(n => n.textContent = r.name);
      el.querySelectorAll('[data-review-date]').forEach(n => n.textContent = fmt(r.date));
      el.querySelectorAll('[data-review-stars]').forEach(n => { n.textContent = '★'.repeat(r.stars); n.setAttribute('aria-label', `${r.stars} out of 5 stars`); });
      el.querySelectorAll('[data-review-link]').forEach(a => { a.href = GBP_URL; a.target = '_blank'; a.rel = 'noopener'; });
      el.hidden = false;
    });
    root.querySelectorAll('[data-review-count]').forEach(el => { if (count) el.textContent = `${count} Google reviews`; });
  }

  window.ABBReviews = { load, fill, sentenceWith, GBP_URL };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => fill());
  else fill();
})();
