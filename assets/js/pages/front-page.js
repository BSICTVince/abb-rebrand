const ex = [
    { head: ['Month','Sales','Costs','Bank bal.','Debtors'], rows: [['Jul','$41,200','$33,900','$18,400','$11,300'],['Aug','$44,800','$36,100','$15,900','$17,600'],['Sep','$48,600','$38,400','$13,100','$24,200']],
      say: ['Sales are up 18% since July, but your bank balance is down.', 'Customers are taking longer to pay: 21 days in July, 47 now. Growth is tying up your cash.', 'Send reminders at day 14 and move your biggest late payer to 14-day terms. We\'ll check progress next month.'] },
    { head: ['Quarter','Revenue','COGS','Gross %','Quotes'], rows: [['Q1','$118,000','$68,400','42%','31'],['Q2','$124,500','$77,200','38%','29'],['Q3','$131,000','$85,100','35%','33']],
      say: ['Revenue is growing, but your margin has slipped from 42% to 35%.', 'Supplier costs went up and your recent quotes were priced off the old numbers. You\'re working harder for less.', 'That gap between quoted and actual margin is the number to watch on every job.'] },
    { head: ['Month','Revenue','Wages','Wages %','Hours billed'], rows: [['Jun','$62,000','$30,400','49%','410'],['Jul','$63,500','$34,200','54%','412'],['Aug','$64,100','$37,200','58%','415']],
      say: ['Wages have gone from 49% to 58% of revenue.', 'Wages are up, but billed hours barely moved over the same months.', 'Hours worked against hours billed over the past eight weeks show where the extra wages went.'] },
    { head: ['Quarter','Sales GST','Purchase GST','Net payable','Missing inv.'], rows: [['Q1','$9,100','$4,800','$4,300','2'],['Q2','$9,700','$4,900','$4,800','4'],['Q3','$11,200','$4,600','$6,600','9']],
      say: ['Your GST bill jumped from $4,800 to $6,600.', 'Sales grew, but claimable purchases didn\'t, and nine supplier invoices are missing from the file.', 'Nine missing invoices mean some GST credits may not be counted yet. We chase these before lodgement.'] }
  ];
  // Google reviews carousel.
  // Source 1 (live site): the Trustindex widget inside #ti-source, which syncs from Google.
  // Source 2 (this static preview only): the #reviews-snapshot JSON copied from that widget.
  function readReviews() {
    const j = document.getElementById('abb-reviews');
    if (j) { try { const d = JSON.parse(j.textContent); if (d.list.length) return d; } catch (e) {} }
    const items = [...document.querySelectorAll('#ti-source .ti-review-item')];
    if (items.length) {
      const seen = new Set();
      return {
        live: true,
        count: (document.getElementById('ti-source').textContent.match(/(\d+)\s+Google reviews/) || [])[1],
        list: items.map(el => ({
          name: el.querySelector('.ti-name')?.textContent.trim(),
          date: el.dataset.time ? new Date(+el.dataset.time * 1000).toISOString().slice(0, 7) : '',
          avatar: el.querySelector('.ti-profile-img img')?.src,
          stars: [...el.querySelectorAll('img.ti-star')].filter(i => /\/f\.svg/.test(i.src)).length || 5,
          text: (el.querySelector('.ti-review-content, .ti-review-text-container')?.textContent || '').trim()
        })).filter(r => r.name && !seen.has(r.name + r.text) && seen.add(r.name + r.text))
      };
    }
    return { live: false, count: 0, list: [] };
  }
  const star = '<svg width="16" height="16" viewBox="0 0 24 24" fill="#FBBC04" aria-hidden="true"><path d="M12 2l3 6.9 7.5.7-5.7 5 1.7 7.4L12 18.3 5.5 22l1.7-7.4-5.7-5 7.5-.7z"/></svg>';
  const gIcon = '<svg width="18" height="18" viewBox="0 0 48 48" aria-label="Posted on Google"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg>';
  const esc = t => String(t).replace(/[&<>"]/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
  const fmt = d => d ? new Date(d + '-01').toLocaleDateString('en-AU', { month: 'short', year: 'numeric' }) : '';
  const src = readReviews();
  const track = document.getElementById('reviews');
  track.innerHTML = src.list.map(r => `
    <figure class="snap-start shrink-0 w-[86%] sm:w-[calc(50%-0.625rem)] lg:w-[calc(33.333%-0.84rem)] flex flex-col rounded-3xl bg-white text-ink p-6">
      <div class="flex items-center gap-3">
        <span class="relative grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-full bg-brand font-semibold text-ink">${esc(r.name[0])}${r.avatar ? `<img loading="lazy" decoding="async" src="${esc(r.avatar)}" alt="" class="absolute inset-0 h-full w-full object-cover" referrerpolicy="no-referrer" onerror="this.remove()">` : ''}</span>
        <figcaption class="leading-tight flex-1"><span class="block font-semibold">${esc(r.name)}</span><span class="text-sm text-ink/55">${fmt(r.date)}</span></figcaption>
        ${gIcon}
      </div>
      <div class="mt-3 flex gap-0.5" aria-label="${r.stars} out of 5 stars">${star.repeat(r.stars)}</div>
      <blockquote class="mt-3 text-[15px] text-ink/85 line-clamp-6">${esc(r.text)}</blockquote>
      ${r.text.length > 300 ? '<button class="more mt-auto pt-3 self-start text-sm font-semibold underline underline-offset-4">Read more</button>' : ''}
    </figure>`).join('');
  track.querySelectorAll('.more').forEach(b => b.addEventListener('click', () => {
    const q = b.previousElementSibling, open = q.classList.toggle('line-clamp-6') === false;
    b.textContent = open ? 'Show less' : 'Read more';
  }));
  document.getElementById('reviewCount').textContent = (src.count || src.list.length) + ' Google reviews';
  document.getElementById('revNote').textContent = src.live ? 'Pulled automatically from Google.' : '';

  // carousel controls: arrows move one page, dots show position, swipe and trackpad scroll work natively
  const cards = [...track.children];
  const perView = () => cards[0] ? Math.max(1, Math.round(track.clientWidth / cards[0].getBoundingClientRect().width)) : 1;
  const pages = () => Math.ceil(cards.length / perView());
  const dots = document.getElementById('revDots');
  const page = () => Math.round(track.scrollLeft / track.clientWidth);
  function go(i) {
    const n = Math.min(Math.max(i, 0), pages() - 1);
    track.scrollTo({ left: cards[n * perView()].offsetLeft - cards[0].offsetLeft });
  }
  function syncDots() {
    const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    const cur = atEnd ? pages() - 1 : page();
    dots.querySelectorAll('button').forEach((d, i) => {
      d.className = 'h-2.5 rounded-full transition-all ' + (i === cur ? 'w-8 bg-brand' : 'w-2.5 bg-white/30 hover:bg-white/60');
      d.setAttribute('aria-current', i === cur);
    });
    document.getElementById('revPrev').disabled = track.scrollLeft <= 4;
    document.getElementById('revNext').disabled = atEnd;
  }
  function drawDots() {
    dots.innerHTML = Array.from({ length: pages() }, (_, i) => `<button aria-label="Go to reviews page ${i + 1}" data-i="${i}"></button>`).join('');
    dots.querySelectorAll('button').forEach(d => d.addEventListener('click', () => go(+d.dataset.i)));
    syncDots();
  }
  document.getElementById('revPrev').addEventListener('click', () => go(page() - 1));
  document.getElementById('revNext').addEventListener('click', () => go(page() + 1));
  track.addEventListener('scroll', () => requestAnimationFrame(syncDots), { passive: true });
  addEventListener('resize', drawDots);
  drawDots();

  // Scroll story hero, built from still images.
  // Scroll sets a target; the scene eases toward it every frame, so it glides while you scroll and
  // settles when you stop. Each still slowly zooms and drifts while it is on screen, then crossfades.
  (function () {
    const story = document.getElementById('story');
    if (!story) return;
    const imgs = [...document.querySelectorAll('#sBg img')],
      meaning = document.getElementById('sMeaning'), team = document.getElementById('sTeam'),
      hint = document.getElementById('sHint'),
      copies = [...story.querySelectorAll('.s-copy')], steps = [...document.querySelectorAll('#sSteps li')];

    meaning.innerHTML = [
      ['The report shows', 'Sales up 18%, but the bank balance is down 12%.', 'bg-black/55 backdrop-blur-md ring-1 ring-white/20 text-white'],
      ['What it means', 'Customers now take 47 days to pay, so growth is tying up your cash.', 'bg-black/55 backdrop-blur-md ring-1 ring-white/20 text-white'],
      ['What we\'d do next', 'Reminders at day 14, and 14-day terms for your biggest late payer.', 'bg-brand text-ink']
    ].map(([h, t, c], i) => `<div class="m-card rounded-2xl ${c} p-4 md:p-5 opacity-0 will-change-transform"><p class="eyebrow ${i === 2 ? 'text-ink/70' : 'text-brand'} mb-1">${i + 1}. ${h}</p><p class="text-[15px] md:text-[17px] leading-snug">${t}</p></div>`).join('')
      + '<p class="m-card text-xs text-white/60 opacity-0">Illustrative example</p>';
    const mCards = [...meaning.children];

    // ---- Homepage scroll story, built with GSAP (gsap.com/resources/Wordpress approach).
    // One master timeline runs 0 to 1 and is scrubbed by ScrollTrigger. The section is 520vh tall and #stage is
    // pinned with CSS (position: sticky), so timeline position === scroll progress. Every number below is a position
    // on that 0..1 line. gsap.matchMedia() turns it all off for visitors who ask for reduced motion.
    gsap.registerPlugin(ScrollTrigger);
    const shade = document.getElementById('sShade');
    const N = imgs.length - 1;                    // 7 gaps between the 8 stills
    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
      const tl = gsap.timeline({
        defaults: { ease: 'none' },
        scrollTrigger: { trigger: story, start: 'top top', end: 'bottom bottom', scrub: 0.6, invalidateOnRefresh: true },
        onUpdate: sync
      });

      // 1. The 8 stills: each one slowly zooms and drifts while it is around, and crossfades into the next.
      imgs.forEach((im, k) => {
        const [px, py] = im.dataset.pan.split(',').map(Number);
        const t0 = Math.max(0, (k - 1) / N), t1 = Math.min(1, (k + 1) / N);      // the stretch image k is "alive"
        const life = t => (t * N - k + 1) / 2;                                  // 0 when it arrives, 1 when it leaves
        const pose = l => ({ scale: 1.04 + 0.1 * l, xPercent: px * l * 1.6, yPercent: py * l * 1.2 });
        tl.fromTo(im, pose(life(t0)), { ...pose(life(t1)), duration: t1 - t0 }, t0);
        if (k > 0) tl.fromTo(im, { opacity: 0 }, { opacity: 1, duration: 0.4 / N }, (k - 0.7) / N);
        if (k < N) tl.to(im, { opacity: 0, duration: 0.4 / N }, (k + 0.3) / N);
      });

      // 2. The four headline scenes: [fade in from, to, fade out from, to]
      const scenes = [[null, null, 0.17, 0.23], [0.25, 0.3, 0.45, 0.5], [0.52, 0.56, 0.72, 0.77], [0.8, 0.85, null, null]];
      scenes.forEach(([a, b, c, d], i) => {
        if (a !== null) tl.fromTo(copies[i], { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: b - a }, a);
        if (c !== null) tl.to(copies[i], { opacity: 0, y: -24, duration: d - c }, c);
      });

      // 3. "Report shows / What it means / What we'd do next" cards, then the illustrative note
      mCards.forEach((m, i) => {
        tl.fromTo(m, { opacity: 0, y: 24 }, { opacity: 1, y: 0, duration: 0.08, ease: 'power3.inOut' }, 0.52 + i * 0.04)
          .to(m, { opacity: 0, duration: 0.05 }, 0.73);
      });

      // 4. Shade, team photo, scroll hint
      tl.fromTo(shade, { opacity: 0 }, { opacity: 1, duration: 0.1 }, 0.78)
        .fromTo(team, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.08, ease: 'power3.inOut' }, 0.82)
        .to(hint, { opacity: 0, duration: 0.06 }, 0.02);

      // Progress dots and screen-reader state follow the timeline.
      function sync() {
        const p = tl.progress();
        const chapter = p < 0.24 ? 0 : p < 0.51 ? 1 : p < 0.79 ? 2 : 3;
        steps.forEach((s, i) => { s.className = i === chapter ? 'text-brand' : ''; });
        copies.forEach(el => {
          const on = gsap.getProperty(el, 'opacity') > 0.5;
          el.style.pointerEvents = on ? 'auto' : 'none';
          el.setAttribute('aria-hidden', !on);
        });
      }
      sync();
    });

    mm.add('(prefers-reduced-motion: reduce)', () => {
      story.style.height = '100vh';               // no pinned scroll story: show the first scene
      return () => { story.style.height = ''; };
    });
  })();

  const labels = ['The report shows', 'What it means', 'What we\'d do next'];
  const sheet = document.getElementById('sheet'), convo = document.getElementById('convo');
  const tabs = [...document.querySelectorAll('[role=tab]')];
  function pick(i) {
    const e = ex[i];
    tabs.forEach((t, n) => { t.setAttribute('aria-selected', n === i); t.tabIndex = n === i ? 0 : -1; });
    document.getElementById('stage').setAttribute('aria-labelledby', 't' + i);
    sheet.innerHTML = '<thead><tr>' + e.head.map(h => `<th>${h}</th>`).join('') + '</tr></thead><tbody>' + e.rows.map(r => '<tr>' + r.map(c => `<td>${c}</td>`).join('') + '</tr>').join('') + '</tbody>';
    convo.innerHTML = e.say.map((t, n) => `<div class="pop rounded-2xl ${n === 2 ? 'bg-brand text-ink' : 'bg-white/10'} p-4" style="animation-delay:${n * 90}ms"><p class="eyebrow ${n === 2 ? 'text-ink/70' : 'text-brand'} mb-1">${n + 1}. ${labels[n]}</p><p class="text-[17px]">${t}</p></div>`).join('');
  }
  tabs.forEach((t, i) => {
    t.addEventListener('click', () => pick(i));
    t.addEventListener('keydown', (ev) => {
      if (ev.key === 'ArrowRight' || ev.key === 'ArrowLeft') { const n = (i + (ev.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length; pick(n); tabs[n].focus(); }
    });
  });
  pick(0);
  const mb = document.getElementById('menuBtn'), mn = document.getElementById('mobileNav');
  mb.addEventListener('click', () => { const open = mn.classList.toggle('hidden') === false; mb.setAttribute('aria-expanded', open); });
  mn.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { mn.classList.add('hidden'); mb.setAttribute('aria-expanded', false); }));
