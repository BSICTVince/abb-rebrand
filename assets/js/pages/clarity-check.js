(function () {
  const app = document.getElementById('app'), bar = document.getElementById('bar'),
        back = document.getElementById('back'), stepCount = document.getElementById('stepCount');
  const A = {};          // answers
  let mode = 'owner';    // 'owner' or 'adviser' (an accountant checking for a client)
  const you = () => mode === 'adviser' ? 'your client' : 'you';
  const your = () => mode === 'adviser' ? "your client's" : 'your';
  const cap = s => s[0].toUpperCase() + s.slice(1);

  // Which reviewer to show for each situation. The words themselves come from Google via reviews.js.
  const quotes = {
    starting: ['Nick Franklin', 'get our company off the ground'],
    solo: ['Ding', 'Nothing is ever a hassle'],
    growing: ['Lauren Parry', 'focus on growing our business'],
    established: ['Warwick Jackson', 'clarity on their position'],
    adviser: ['Joe Sharpe', 'confidently referring my clients']
  };

  // Each step is either a question or an "insight" screen between questions (the BetterMe rhythm, kept honest).
  const steps = [
    { id: 'who', type: 'single', eyebrow: 'Business Clarity Check · 2 minutes',
      title: () => 'Who are you checking for?',
      sub: () => 'No sign-up needed. You’ll see your result straight away.',
      options: [['owner', 'My own business', '🏠'], ['adviser', 'A client of mine (I’m an accountant or adviser)', '🤝']],
      onPick: v => { mode = v; } },
    { id: 'stage', type: 'single', title: () => `Which best describes ${your()} business right now?`,
      options: [['starting', 'Just starting out', '🌱'], ['solo', 'Solo or small, and steady', '🧭'], ['growing', 'Growing, with a small team (2–10)', '📈'], ['established', 'Established team (10+)', '🏢']] },
    { id: 'team', type: 'single', title: () => 'How many people are on the payroll?',
      options: [['0', 'Just the owner', '👤'], ['1-5', '1–5 people', '👥'], ['6-20', '6–20 people', '👨‍👩‍👧‍👦'], ['21+', '21 or more', '🏟️']] },
    { id: 'i1', type: 'insight', render: () => {
        const q = quotes[mode === 'adviser' ? 'adviser' : (A.stage || 'growing')];
        return `<p class="eyebrow text-ink/60 mb-3">You’re in good company</p>
          <h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">Since 2008 we’ve helped businesses just like ${mode === 'adviser' ? 'your client’s' : 'yours'}.</h2>
          <p class="mt-4 text-lg text-ink/75">Trades, childcare, allied health, professional services and hospitality, across Sydney, the Central Coast and beyond.</p>
          <figure data-review="${q[0]}" data-excerpt="${q[1]}" hidden class="mt-8 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5"><div data-review-stars class="text-[#FBBC04] text-lg tracking-tight"></div><blockquote data-review-text class="mt-2 font-display text-xl leading-snug"></blockquote><figcaption class="mt-3 text-sm text-ink/60"><span data-review-name></span> · <a data-review-link class="underline underline-offset-2">Google review</a></figcaption></figure>`; } },
    { id: 'confidence', type: 'scale', title: () => `When ${you()} look${mode === 'adviser' ? 's' : ''} at the Profit & Loss, how clear is it what it means?`,
      sub: () => 'Be honest. Most people pick 1 or 2.',
      labels: ['Lost', 'Foggy', 'Getting there', 'Mostly clear', 'Could explain it to the bank'] },
    { id: 'current', type: 'single', title: () => `How up to date are ${your()} books?`,
      options: [['week', 'Reconciled this week', '✅'], ['month', 'Within the last month', '🗓️'], ['behind', 'A few months behind', '⏳'], ['unsure', 'Honestly, not sure', '🤷']] },
    { id: 'i2', type: 'insight', render: () => {
        const behind = A.current === 'behind' || A.current === 'unsure';
        return behind
          ? `<p class="eyebrow text-ink/60 mb-3">Good to know</p>
             <h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">Behind is common, and fixable.</h2>
             <p class="mt-4 text-lg text-ink/75">Catch-up and rescue work is a regular part of what we do. We review the file, work through it in order, and tell ${you()} exactly what’s been fixed and what still needs attention.</p>
             <div class="mt-8 grid grid-cols-3 gap-3 text-center">
               ${['Review the file', 'Catch up in order', 'Explain what changed'].map((t, i) => `<div class="rounded-2xl bg-white p-4 ring-1 ring-black/5"><p class="font-mono text-brand text-sm">0${i + 1}</p><p class="mt-1 text-sm font-medium">${t}</p></div>`).join('')}
             </div>`
          : `<p class="eyebrow text-ink/60 mb-3">Nice work</p>
             <h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">Up-to-date books are the foundation.</h2>
             <p class="mt-4 text-lg text-ink/75">The next step is reading them properly: what changed this month, and why.</p>
             <div class="mt-8 rounded-3xl bg-ink text-white p-6"><p class="eyebrow text-brand mb-2">What a monthly review covers</p><ul class="space-y-2 text-[17px]"><li>• What changed, in plain English</li><li>• Why it changed</li><li>• What it means for your business</li></ul></div>`;
      } },
    { id: 'time', type: 'multi', title: () => 'What takes up the most time? Pick any that apply.',
      options: [['entry', 'Data entry and receipts', '🧾'], ['payroll', 'Payroll and super', '💸'], ['bas', 'BAS and GST', '🏛️'], ['chasing', 'Chasing unpaid invoices', '📬'], ['meaning', 'Working out what the numbers mean', '🤔'], ['software', 'Software set-up and fixes', '⚙️']] },
    { id: 'hours', type: 'single', title: () => 'Roughly how many hours a week go on bookkeeping and admin?',
      options: [['1', 'Under 2 hours', '⏱️'], ['3.5', '2–5 hours', '⏱️'], ['7.5', '5–10 hours', '⏱️'], ['12', '10+ hours', '⏱️']] },
    { id: 'decision', type: 'single', title: () => 'What’s coming up in the next 6 months?',
      options: [['hire', 'Hiring someone', '🧑‍💼'], ['price', 'Raising prices', '🏷️'], ['buy', 'A big purchase (vehicle, equipment, fit-out)', '🚚'], ['cash', 'Getting on top of cash flow', '💧'], ['peace', 'Nothing big, just peace of mind', '🧘']] },
    { id: 'i3', type: 'insight', render: () => {
        const ex = examples[A.decision || 'cash'];
        return `<p class="eyebrow text-ink/60 mb-3">This is what we mean by clarity</p>
          <h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">Before ${ex.topic}, here’s how we’d read the numbers.</h2>
          <div class="mt-8 space-y-3">
            ${[['The report shows', ex.shows, 'bg-white ring-1 ring-black/5'], ['What it means', ex.means, 'bg-white ring-1 ring-black/5'], ['What we’d look at next', ex.next, 'bg-brand']].map(([h, t, c], i) => `<div class="step-in rounded-2xl ${c} p-5" style="animation-delay:${i * 120}ms"><p class="eyebrow ${i === 2 ? 'text-ink/70' : 'text-brand'} mb-1">${i + 1}. ${h}</p><p class="text-[17px]">${t}</p></div>`).join('')}
          </div>
          <p class="mt-3 text-xs text-ink/50">Illustrative example, not client data.</p>`; } },
    { id: 'software', type: 'single', title: () => 'Which software are the books in?',
      options: [['xero', 'Xero', '☁️'], ['qbo', 'QuickBooks Online', '☁️'], ['sheets', 'Spreadsheets', '📊'], ['other', 'Something else', '💻'], ['unsure', 'Not sure', '🤷']] },
    { id: 'building', type: 'building' },
    { id: 'result', type: 'result' }
  ];

  const examples = {
    hire:  { topic: 'hiring', shows: 'Wages have gone from 49% to 58% of revenue.', means: 'Wages are up, but billed hours barely moved.', next: 'Hours worked against hours billed over 8 weeks, which shows where the extra wages went.' },
    price: { topic: 'changing prices', shows: 'Revenue is up, but gross margin slipped from 42% to 35%.', means: 'Costs rose and quotes were priced off old numbers. More work, less profit.', next: 'Margin on your most common jobs, quoted against actual.' },
    buy:   { topic: 'a big purchase', shows: 'The bank balance looks healthy this month.', means: 'Two BAS payments and a quiet quarter are coming. Cash dips in 10 weeks.', next: 'The next 13 weeks of cash, which shows when payments fall due.' },
    cash:  { topic: 'tackling cash flow', shows: 'Sales up 18%, but the bank balance is down 12%.', means: 'Customers now take 47 days to pay, so growth is tying up cash.', next: 'How many days customers take to pay, and which invoices are overdue.' },
    peace: { topic: 'anything else', shows: 'Everything is reconciled and BAS is lodged.', means: 'You’re on track. The value now is spotting trends early.', next: 'A short monthly check-in, so changes show up early.' }
  };

  const qSteps = steps.filter(s => !['insight', 'building', 'result'].includes(s.type));
  let i = 0;

  function go(n) { i = Math.max(0, Math.min(n, steps.length - 1)); render(); scrollTo({ top: 0 }); }
  function next() { go(i + 1); }

  function progress() {
    const answered = steps.slice(0, i).filter(s => qSteps.includes(s)).length;
    bar.style.width = steps[i].type === 'result' ? '100%' : Math.round(answered / qSteps.length * 100) + '%';
    const qIdx = qSteps.indexOf(steps[i]);
    stepCount.textContent = qIdx >= 0 ? `${qIdx + 1}/${qSteps.length}` : '';
    back.classList.toggle('invisible', i === 0 || ['building', 'result'].includes(steps[i].type));
  }

  function optionBtn([v, label, icon], selected, role) {
    return `<button class="opt w-full flex items-center gap-4 rounded-2xl border-2 border-black/10 bg-white px-5 py-4 text-left text-[17px] font-medium hover:border-brand transition" data-v="${v}" ${role === 'checkbox' ? `role="checkbox" aria-checked="${selected}"` : `aria-pressed="${selected}"`}>
      <span class="text-2xl" aria-hidden="true">${icon}</span><span class="flex-1">${label}</span>
      ${role === 'checkbox' ? '<span class="tick grid h-6 w-6 place-items-center rounded-md border-2 border-black/20 text-xs font-bold">✓</span>' : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-ink/30"><path d="M9 6l6 6-6 6"/></svg>'}
    </button>`;
  }

  function render() {
    const s = steps[i];
    progress();
    let html = '';
    if (s.type === 'single') {
      html = `${s.eyebrow ? `<p class="eyebrow text-ink/60 mb-3">${s.eyebrow}</p>` : ''}
        <h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">${s.title()}</h2>
        ${s.sub ? `<p class="mt-3 text-ink/65">${s.sub()}</p>` : ''}
        <div class="mt-8 space-y-3">${s.options.map(o => optionBtn(o, A[s.id] === o[0])).join('')}</div>`;
    } else if (s.type === 'multi') {
      const sel = A[s.id] || [];
      html = `<h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">${s.title()}</h2>
        <div class="mt-8 space-y-3">${s.options.map(o => optionBtn(o, sel.includes(o[0]), 'checkbox')).join('')}</div>
        <button id="cont" class="mt-8 w-full rounded-full bg-ink text-white py-4 font-semibold disabled:opacity-40" ${sel.length ? '' : 'disabled'}>Continue</button>`;
    } else if (s.type === 'scale') {
      html = `<h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">${s.title()}</h2>
        <p class="mt-3 text-ink/65">${s.sub()}</p>
        <div class="mt-8 grid grid-cols-5 gap-2" role="radiogroup">${s.labels.map((l, n) =>
          `<button class="opt flex flex-col items-center gap-2 rounded-2xl border-2 border-black/10 bg-white px-1 py-4 hover:border-brand transition" data-v="${n + 1}" aria-pressed="${A[s.id] === n + 1}" aria-label="${n + 1}: ${l}">
             <span class="font-display text-2xl font-semibold">${n + 1}</span><span class="text-[11px] leading-tight text-ink/60 text-center">${l}</span></button>`).join('')}</div>`;
    } else if (s.type === 'insight') {
      html = `${s.render()}<button id="cont" class="mt-10 w-full rounded-full bg-ink text-white py-4 font-semibold hover:bg-black">Continue</button>`;
    } else if (s.type === 'building') {
      const lines = ['Reading your answers', 'Matching you with similar businesses', 'Reading your numbers'];
      html = `<div class="text-center py-10">
        <svg width="120" height="120" viewBox="0 0 120 120" class="mx-auto -rotate-90"><circle cx="60" cy="60" r="52" fill="none" stroke-width="10" class="ring-track"/><circle id="ring" cx="60" cy="60" r="52" fill="none" stroke="#0cb4da" stroke-width="10" stroke-linecap="round" stroke-dasharray="327" stroke-dashoffset="327" style="transition:stroke-dashoffset 2.6s ease"/></svg>
        <h2 class="mt-8 font-display font-semibold text-3xl">Building ${your()} clarity report</h2>
        <ul class="mt-8 inline-flex flex-col gap-3 text-left">${lines.map((l, n) => `<li class="flex items-center gap-3 opacity-30 transition-opacity duration-500" data-n="${n}"><span class="grid h-6 w-6 place-items-center rounded-full bg-brand text-xs font-bold">✓</span>${l}</li>`).join('')}</ul></div>`;
    } else if (s.type === 'result') {
      html = resultHtml();
    }
    app.innerHTML = `<div class="step-in">${html}</div>`;
    if (window.ABBReviews) ABBReviews.fill(app);   // fill any Google review on this screen
    wire(s);
  }

  function wire(s) {
    app.querySelectorAll('.opt').forEach(b => b.addEventListener('click', () => {
      const v = b.dataset.v;
      if (s.type === 'multi') {
        const sel = new Set(A[s.id] || []);
        sel.has(v) ? sel.delete(v) : sel.add(v);
        A[s.id] = [...sel];
        b.setAttribute('aria-checked', sel.has(v));
        app.querySelector('#cont').disabled = !sel.size;
        return;
      }
      A[s.id] = s.type === 'scale' ? +v : v;
      if (s.onPick) s.onPick(v);
      app.querySelectorAll('.opt').forEach(o => o.setAttribute('aria-pressed', o === b));
      setTimeout(next, 220);  // brief confirmation, then move on: one tap per question
    }));
    const c = app.querySelector('#cont'); if (c) c.addEventListener('click', next);
    if (s.type === 'building') {
      requestAnimationFrame(() => { const r = document.getElementById('ring'); if (r) r.style.strokeDashoffset = '0'; });
      app.querySelectorAll('[data-n]').forEach(li => setTimeout(() => li.style.opacity = 1, 500 + li.dataset.n * 800));
      setTimeout(next, 3000);
    }
    if (s.type === 'result') wireResult();
  }
  back.addEventListener('click', () => {
    let n = i - 1;
    while (n > 0 && steps[n].type === 'building') n--;
    go(n);
  });

  // ---- scoring: transparent, based only on what the visitor told us ----
  function score() {
    const conf = ((A.confidence || 1) - 1) / 4 * 30;
    const cur = { week: 25, month: 18, behind: 6, unsure: 3 }[A.current] ?? 3;
    const hrs = { '1': 20, '3.5': 14, '7.5': 7, '12': 2 }[A.hours] ?? 7;
    const sw = { xero: 15, qbo: 15, other: 9, sheets: 6, unsure: 3 }[A.software] ?? 6;
    const load = Math.max(0, 10 - 2 * (A.time || []).length);
    return Math.round(conf + cur + hrs + sw + load);
  }
  function plan() {
    if (A.current === 'behind' || A.current === 'unsure') return ['Rescue, then Foundation', 'Get the books caught up and accurate first, then keep them that way.'];
    if (A.stage === 'starting' || A.stage === 'solo') return ['Next-Stage Session', 'One session to map where ' + you() + ' are, what to fix and what to set up before the next stage.'];
    if (A.stage === 'established' || A.decision === 'hire' || A.decision === 'buy') return ['Growth', 'Monthly reviews plus a cash-flow report and a quarterly review, so you can see where your numbers are heading.'];
    return ['Clarity', 'Books kept right, plus a monthly plain-English review and agreed next steps.'];
  }
  function profile() {
    if (A.current === 'behind' || A.current === 'unsure') return 'The Catch-up Case';
    return { starting: 'The Fresh Starter', solo: 'The Steady Operator', growing: 'The Busy Grower', established: 'The Established Team' }[A.stage] || 'The Busy Grower';
  }
  function findings() {
    const f = [];
    if ((A.confidence || 1) <= 2) f.push([`Decisions are being made without a clear read of the numbers.`, `A monthly walk-through in plain English fixes that. No jargon.`]);
    if (A.current === 'behind' || A.current === 'unsure') f.push([`The books aren’t current, so any report is already out of date.`, `A catch-up comes first. Then everything else gets easier.`]);
    const h = +A.hours || 0;
    if (h >= 3.5) f.push([`About ${Math.round(h * 48)} hours a year go on admin (from ${your()} answer, over 48 working weeks).`, mode === 'adviser' ? 'That’s time your client could spend on the business, or at home.' : 'That’s time you could spend growing the business, or at home with family.']);
    const ex = examples[A.decision];
    if (ex && A.decision !== 'peace') f.push([`${cap(ex.topic)} is on the cards.`, `The number we’d look at first: ${{ hire: 'wages as a share of revenue, and billed hours', price: 'gross margin on your most common jobs', buy: 'the next 13 weeks of cash', cash: 'how many days customers take to pay' }[A.decision]}.`]);
    if ((A.time || []).includes('meaning')) f.push([`Working out what the numbers mean is taking real time.`, `That’s exactly the part we do with ${you()}, every month.`]);
    if (!f.length) f.push([`${cap(your())} books are in good shape.`, `The value now is spotting trends early and planning ahead.`]);
    return f.slice(0, 3);
  }

  function resultHtml() {
    const sc = score(), [planName, planWhy] = plan();
    const band = sc >= 75 ? 'In good shape' : sc >= 50 ? 'Busy, but managing' : sc >= 30 ? 'Stretched' : 'Time for a reset';
    const dash = 327 - 327 * sc / 100;
    const summary = encodeURIComponent(`Clarity check: ${sc}/100, ${profile()}, plan: ${planName}`);
    return `
      <p class="eyebrow text-ink/60 mb-3 text-center">${mode === 'adviser' ? 'Your client’s' : 'Your'} clarity report</p>
      <div class="rounded-3xl bg-white p-6 md:p-8 shadow-sm ring-1 ring-black/5 text-center">
        <div class="relative mx-auto h-36 w-36">
          <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90"><circle cx="60" cy="60" r="52" fill="none" stroke-width="10" class="ring-track"/><circle id="scoreRing" cx="60" cy="60" r="52" fill="none" stroke="#0cb4da" stroke-width="10" stroke-linecap="round" stroke-dasharray="327" stroke-dashoffset="327" data-to="${dash}" style="transition:stroke-dashoffset 1.2s ease"/></svg>
          <div class="absolute inset-0 grid place-items-center"><div><span class="font-display text-4xl font-semibold">${sc}</span><span class="text-ink/50">/100</span></div></div>
        </div>
        <h2 class="mt-4 font-display font-semibold text-3xl">${profile()}</h2>
        <p class="mt-1 text-ink/65">Clarity score: <strong>${band}</strong></p>
      </div>

      <h2 class="mt-10 font-display font-semibold text-2xl">What ${your()} answers tell us</h2>
      <ol class="mt-4 space-y-3">${findings().map(([h, t], n) => `<li class="flex gap-4 rounded-2xl bg-white p-5 ring-1 ring-black/5"><span class="font-mono text-brand">0${n + 1}</span><div><p class="font-semibold">${h}</p><p class="mt-1 text-ink/70">${t}</p></div></li>`).join('')}</ol>

      <div class="mt-8 rounded-3xl bg-ink text-white p-6 md:p-8">
        <p class="eyebrow text-brand mb-2">Recommended next step</p>
        <h2 class="font-display font-semibold text-3xl">${planName}</h2>
        <p class="mt-2 text-white/80">${planWhy}</p>
        <a href="https://calendly.com/jacquicubis/chat-with-jacqui?a1=${summary}" class="mt-6 block rounded-full bg-brand text-ink py-4 text-center font-semibold hover:bg-white transition">Book a free clarity chat to talk it through</a>
        <p class="mt-3 text-center text-sm text-white/60">Or call 1300 710 863</p>
      </div>

      <form id="lead" class="mt-8 rounded-3xl bg-white p-6 md:p-8 ring-1 ring-black/5" novalidate>
        <h2 class="font-display font-semibold text-2xl">Want a copy of this report?</h2>
        <p class="mt-1 text-ink/65">We’ll email it ${mode === 'adviser' ? 'to you, ready to share with your client' : 'to you'}. Optional.</p>
        <div class="mt-5 grid sm:grid-cols-2 gap-3">
          <label class="block"><span class="text-sm font-medium">First name</span><input name="first" required class="mt-1 w-full rounded-xl border-2 border-black/10 px-4 py-3 focus:border-brand outline-none"></label>
          <label class="block"><span class="text-sm font-medium">Email</span><input name="email" type="email" required class="mt-1 w-full rounded-xl border-2 border-black/10 px-4 py-3 focus:border-brand outline-none"></label>
          <label class="block sm:col-span-2"><span class="text-sm font-medium">${mode === 'adviser' ? 'Your practice name' : 'Business name'}</span><input name="business" class="mt-1 w-full rounded-xl border-2 border-black/10 px-4 py-3 focus:border-brand outline-none"></label>
        </div>
        <label class="mt-4 flex gap-3 text-sm text-ink/70"><input type="checkbox" name="consent" required class="mt-0.5 h-4 w-4 accent-[#0cb4da]">I agree to About Business Bookkeeping contacting me about this report.</label>
        <button class="mt-5 w-full rounded-full bg-ink text-white py-4 font-semibold hover:bg-black">Email me my report</button>
        <p id="leadMsg" class="mt-3 text-sm text-center"></p>
      </form>

      <button id="restart" class="mt-6 w-full text-sm text-ink/60 underline underline-offset-4">Start again</button>
      <p class="mt-6 text-xs text-ink/50 text-center">This check is general guidance about bookkeeping, based only on your answers. It isn’t tax or financial advice: for tax questions, speak to your tax agent.</p>`;
  }
  function wireResult() {
    requestAnimationFrame(() => { const r = document.getElementById('scoreRing'); r.style.strokeDashoffset = r.dataset.to; });
    document.getElementById('restart').addEventListener('click', () => { for (const k in A) delete A[k]; mode = 'owner'; go(0); });
    document.getElementById('lead').addEventListener('submit', e => {
      e.preventDefault();
      const f = e.target, msg = document.getElementById('leadMsg');
      if (!f.first.value.trim() || !/^\S+@\S+\.\S+$/.test(f.email.value) || !f.consent.checked) {
        msg.textContent = 'Please add your first name, a valid email, and tick the box.'; msg.className = 'mt-3 text-sm text-center text-red-700'; return;
      }
      msg.textContent = 'Sending...'; msg.className = 'mt-3 text-sm text-center text-ink/70';
      const data = ABB.formData(f);
      Object.assign(data, { mode, score: score(), plan: plan()[0], profile: profile(), answers: JSON.stringify(A) });
      ABB.send('abb_lead', data).then(r => {
        msg.textContent = r.message; msg.className = 'mt-3 text-sm text-center ' + (r.ok ? 'text-ink/80 font-semibold' : 'text-red-700');
      });
    });
  }

  render();
})();
