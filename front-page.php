<?php
/**
 * Template Name: Homepage
 * Applies automatically to the page with slug "front-page" (or pick it from Page Attributes).
 * Generated from the preview file index.html by tools/convert.py.
 */
abb_page('front-page');
get_header();
?>
<!-- HERO: scroll story made from 8 still images (no video needed).
     The stage is pinned while you scroll; scroll position picks the image, which slowly zooms and drifts,
     then crossfades into the next, so the stills play like a film (the lanternbrp.com effect). -->
<section id="story" class="relative bg-black text-white" style="height:520vh">
  <div id="stage" class="sticky top-0 h-screen overflow-hidden">

    <!-- the 8 stills, in story order: mess, overwhelm, organising, report, meaning, calm, time back, life -->
    <div id="sBg" class="absolute inset-0">
      <img fetchpriority="high" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-01.webp')); ?>" alt="Crumpled receipts and a calculator on a wooden desk" class="absolute inset-0 h-full w-full object-cover will-change-transform" data-pan="-1,0">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-02.webp')); ?>" alt="Loose paperwork flying above a desk by a coastal window" class="absolute inset-0 h-full w-full object-cover opacity-0 will-change-transform" data-pan="1,-1">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-03.webp')); ?>" alt="Receipts lifting into a neat stack beside a laptop showing growth charts" class="absolute inset-0 h-full w-full object-cover opacity-0 will-change-transform" data-pan="-1,1">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-04.webp')); ?>" alt="A stack of receipts next to a laptop with a financial dashboard" class="absolute inset-0 h-full w-full object-cover opacity-0 will-change-transform" data-pan="1,0">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-05.webp')); ?>" alt="Close-up of a laptop showing cyan bookkeeping charts" class="absolute inset-0 h-full w-full object-cover opacity-0 will-change-transform" data-pan="-1,0">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-06.webp')); ?>" alt="A tidy desk with a laptop, calculator and neat paperwork by a sunny window" class="absolute inset-0 h-full w-full object-cover opacity-0 will-change-transform" data-pan="0,1">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-07.webp')); ?>" alt="A laptop and coffee mug by an open window overlooking the beach" class="absolute inset-0 h-full w-full object-cover opacity-0 will-change-transform" data-pan="1,0">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-08.webp')); ?>" alt="A sunlit room looking out over the coast" class="absolute inset-0 h-full w-full object-cover opacity-0 will-change-transform" data-pan="-1,-1">
    </div>
    <!-- shade only where the words sit: left on desktop, top on phones -->
    <div class="absolute inset-0 bg-gradient-to-b from-black/75 via-black/30 to-black/55 md:bg-gradient-to-r md:from-black/75 md:via-black/30 md:to-transparent"></div>
    <!-- extra shade for the brightest still (the sunlit window), faded in only for the last chapter -->
    <div id="sShade" class="absolute inset-0 opacity-0 bg-gradient-to-b from-black/60 via-black/30 to-transparent md:bg-gradient-to-r md:from-black/70 md:via-black/35 md:to-transparent"></div>

    <!-- chapter 3: the numbers in plain English -->
    <div id="sMeaning" class="absolute left-4 right-4 bottom-[6%] flex flex-col gap-2.5 md:left-auto md:right-[5%] md:bottom-auto md:top-[calc(50%+40px)] md:w-[38%] md:-translate-y-1/2 md:gap-3"></div>

    <!-- chapter 4: the real team -->
    <figure id="sTeam" class="absolute right-[5%] bottom-[9%] hidden md:block w-[26%] opacity-0 rounded-2xl bg-white/95 p-2 shadow-2xl">
      <img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/PBK_0923-min.jpg.webp" alt="The About Business Bookkeeping team" class="aspect-[4/3] w-full rounded-xl object-cover object-[40%_35%]">
      <figcaption class="px-2 pt-2 pb-1 text-sm text-ink"><span class="font-semibold">The team behind your numbers</span><br><span class="text-ink/60">Registered BAS Agents since 2008</span></figcaption>
    </figure>

    <!-- copy, one block per chapter -->
    <div class="relative mx-auto h-full max-w-7xl px-4 md:px-6">
      <div class="absolute inset-x-4 top-[128px] md:inset-x-6 md:top-1/2 md:mt-[40px] md:-translate-y-1/2 md:max-w-[46%]">
        <div class="s-copy" data-scene="0">
          <h1 class="eyebrow text-brand mb-4">Bookkeepers and Registered BAS Agents · Sydney, Central Coast and beyond</h1>
          <p class="font-display font-semibold text-[2.3rem] sm:text-5xl lg:text-6xl leading-[1.04]">Your numbers, explained. <span class="text-brand">Your next step, clear.</span></p>
          <p class="mt-5 text-base md:text-lg text-white/85 max-w-lg">Receipts, invoices, BAS dates. We keep it all right, then tell you in plain English what it means. Built for trades, construction and manufacturing businesses with staff.</p>
          <div class="mt-7 flex flex-wrap gap-3">
            <a href="https://calendly.com/jacquicubis/chat-with-jacqui" target="_blank" rel="noopener" class="rounded-full bg-brand text-ink px-6 py-3 font-semibold hover:bg-white transition">Book a free clarity chat</a>
            <a href="#translate" class="hidden sm:inline-block rounded-full border border-white/50 px-6 py-3 font-medium hover:bg-white/10 transition">See the difference</a>
          </div>
          <p class="mt-4 text-sm text-white/80">Are you an accountant? <a href="#accountants" class="font-semibold underline underline-offset-4 hover:text-white">See how we work alongside you</a>.</p>
        </div>
        <div class="s-copy absolute inset-x-0 top-0 opacity-0" data-scene="1">
          <p class="eyebrow text-brand mb-4">Step 1 · Sorted</p>
          <h2 class="font-display font-semibold text-[2.1rem] sm:text-5xl leading-[1.06]">From a pile of paper to books you can trust.</h2>
          <p class="mt-5 text-base md:text-lg text-white/85 max-w-lg">Registered BAS Agents reconcile, lodge and keep everything current in Xero or QuickBooks.</p>
        </div>
        <div class="s-copy absolute inset-x-0 top-0 opacity-0" data-scene="2">
          <p class="eyebrow text-brand mb-4">Step 2 · Explained</p>
          <h2 class="font-display font-semibold text-[2.1rem] sm:text-5xl leading-[1.06]">Then we tell you what it means.</h2>
          <p class="mt-5 text-base md:text-lg text-white/85 max-w-lg">Every month, in plain English: what changed and what it means for your business.</p>
        </div>
        <div class="s-copy absolute inset-x-0 top-0 opacity-0" data-scene="3">
          <p class="eyebrow text-brand mb-4">Step 3 · Your time back</p>
          <h2 class="font-display font-semibold text-[2.1rem] sm:text-5xl leading-[1.06]">Grow the business. <span class="text-brand">Still get home for dinner.</span></h2>
          <p class="mt-5 text-base md:text-lg text-white/85 max-w-lg">More time for your business and your family, with people who know your numbers.</p>
          <div class="mt-7 flex flex-wrap gap-3">
            <a href="https://calendly.com/jacquicubis/chat-with-jacqui" target="_blank" rel="noopener" class="rounded-full bg-brand text-ink px-6 py-3 font-semibold hover:bg-white transition">Book a free clarity chat</a>
          </div>
          <a href="#proof" class="mt-6 inline-flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-white/80 hover:text-white">
            <span class="flex items-center gap-1.5"><svg width="14" height="14" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg><span data-review-count>Google reviews</span></span>
            <span class="opacity-40">|</span><span>Since 2008</span>
          </a>
        </div>
      </div>
    </div>

    <!-- progress -->
    <ol id="sSteps" class="absolute bottom-5 left-1/2 -translate-x-1/2 hidden md:flex gap-6 font-mono text-[11px] uppercase tracking-wider text-white/50" aria-hidden="true">
      <li>01 The pile</li><li>02 Sorted</li><li>03 Explained</li><li>04 Time back</li>
    </ol>
    <p id="sHint" class="absolute bottom-5 right-5 md:right-8 flex items-center gap-2 text-xs text-white/70" aria-hidden="true">Scroll <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12l7 7 7-7"/></svg></p>
  </div>
</section>

<!-- PARTNERS & ACCREDITATIONS (full colour) -->
<section class="border-y border-black/10 bg-white" aria-label="Partners and accreditations">
  <div class="mx-auto max-w-7xl px-4 pt-8 flex flex-wrap items-center justify-between gap-2">
    <p class="eyebrow text-ink border-t border-ink pt-3 pr-6">Partners &amp; accreditations</p>
    <p class="eyebrow text-ink/60 hidden sm:block">TPB · ICB · Xero · QuickBooks · Dext · Pure Bookkeeping</p>
  </div>
  <div class="overflow-hidden py-6">
    <ul class="ticker flex w-max items-center"><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0005_ICB-164x180-1.jpg.webp" alt="Institute of Certified Bookkeepers" class="h-14 w-auto"><span class="eyebrow text-ink/70">Institute of Certified Bookkeepers</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0002_QBO-Advanced-Online-Certified-180x180-1.jpg.webp" alt="QuickBooks ProAdvisor" class="h-14 w-auto"><span class="eyebrow text-ink/70">QuickBooks ProAdvisor</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/xero.jpg.webp" alt="Xero Gold Partner" class="h-14 w-auto"><span class="eyebrow text-ink/70">Xero Gold Partner</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0003_TPB-registered-BAS-agent-124x180-1.jpg.webp" alt="TPB Registered BAS Agent" class="h-14 w-auto"><span class="eyebrow text-ink/70">TPB Registered BAS Agent</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0005_ICB-164x180-1.jpg.webp" alt="Institute of Certified Bookkeepers" class="h-14 w-auto"><span class="eyebrow text-ink/70">Institute of Certified Bookkeepers</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0002_QBO-Advanced-Online-Certified-180x180-1.jpg.webp" alt="QuickBooks ProAdvisor" class="h-14 w-auto"><span class="eyebrow text-ink/70">QuickBooks ProAdvisor</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/xero.jpg.webp" alt="Xero Gold Partner" class="h-14 w-auto"><span class="eyebrow text-ink/70">Xero Gold Partner</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0003_TPB-registered-BAS-agent-124x180-1.jpg.webp" alt="TPB Registered BAS Agent" class="h-14 w-auto"><span class="eyebrow text-ink/70">TPB Registered BAS Agent</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0005_ICB-164x180-1.jpg.webp" alt="Institute of Certified Bookkeepers" class="h-14 w-auto"><span class="eyebrow text-ink/70">Institute of Certified Bookkeepers</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0002_QBO-Advanced-Online-Certified-180x180-1.jpg.webp" alt="QuickBooks ProAdvisor" class="h-14 w-auto"><span class="eyebrow text-ink/70">QuickBooks ProAdvisor</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/xero.jpg.webp" alt="Xero Gold Partner" class="h-14 w-auto"><span class="eyebrow text-ink/70">Xero Gold Partner</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0003_TPB-registered-BAS-agent-124x180-1.jpg.webp" alt="TPB Registered BAS Agent" class="h-14 w-auto"><span class="eyebrow text-ink/70">TPB Registered BAS Agent</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0005_ICB-164x180-1.jpg.webp" alt="Institute of Certified Bookkeepers" class="h-14 w-auto"><span class="eyebrow text-ink/70">Institute of Certified Bookkeepers</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0002_QBO-Advanced-Online-Certified-180x180-1.jpg.webp" alt="QuickBooks ProAdvisor" class="h-14 w-auto"><span class="eyebrow text-ink/70">QuickBooks ProAdvisor</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/xero.jpg.webp" alt="Xero Gold Partner" class="h-14 w-auto"><span class="eyebrow text-ink/70">Xero Gold Partner</span></li><li class="flex items-center gap-4 shrink-0 px-8"><img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/logo_0003_TPB-registered-BAS-agent-124x180-1.jpg.webp" alt="TPB Registered BAS Agent" class="h-14 w-auto"><span class="eyebrow text-ink/70">TPB Registered BAS Agent</span></li></ul>
  </div>
</section>

<main id="main">
<!-- TRANSLATION: interactive spreadsheet vs conversation -->
<section id="translate" class="mx-auto max-w-7xl px-4 py-20 md:py-28">
  <div class="max-w-3xl">
    <p class="eyebrow text-ink/70 mb-3">What we do differently</p>
    <h2 class="font-display font-semibold text-4xl md:text-5xl leading-tight">Software can pull the numbers. <span class="hl">It can't tell you what they mean.</span></h2>
    <p class="mt-5 text-lg text-ink/75">Bank feeds and AI tools now handle a lot of the data entry, and so do we. But a report you can't read doesn't help you decide anything. Pick a situation and see the difference.</p>
  </div>

  <div role="tablist" aria-label="Examples" class="mt-8 flex flex-wrap gap-2">
    <button role="tab" id="t0" aria-selected="true" aria-controls="stage" class="tab rounded-full border border-ink/20 px-5 py-2 text-[15px] font-medium">Cash flow</button>
    <button role="tab" id="t1" aria-selected="false" aria-controls="stage" class="tab rounded-full border border-ink/20 px-5 py-2 text-[15px] font-medium">Margins</button>
    <button role="tab" id="t2" aria-selected="false" aria-controls="stage" class="tab rounded-full border border-ink/20 px-5 py-2 text-[15px] font-medium">Payroll</button>
    <button role="tab" id="t3" aria-selected="false" aria-controls="stage" class="tab rounded-full border border-ink/20 px-5 py-2 text-[15px] font-medium">GST and BAS</button>
  </div>

  <div id="stage" role="tabpanel" class="mt-6 grid lg:grid-cols-2 gap-6">
    <div class="rounded-3xl bg-white ring-1 ring-black/10 overflow-hidden">
      <div class="px-5 py-3 bg-gray-100 flex items-center justify-between">
        <p class="eyebrow text-gray-500">What most people get</p><span class="text-xs text-gray-400">report.csv</span>
      </div>
      <div class="overflow-x-auto"><table class="sheet w-full" id="sheet"></table></div>
      <p class="px-5 py-4 text-gray-400 italic text-[15px]">…and then you're on your own.</p>
    </div>
    <div class="rounded-3xl bg-ink text-white p-6 md:p-8">
      <p class="eyebrow text-brand mb-5">What you get with us</p>
      <div id="convo" class="space-y-4"></div>
    </div>
  </div>
  <p class="mt-4 text-sm text-ink/55">Illustrative examples, not client data. Not tax advice: for tax questions, speak to your tax agent.</p>
  <p class="mt-6"><a href="/what-we-do-differently/" class="font-semibold underline underline-offset-4">More on what we do differently →</a></p>
</section>

<!-- PEOPLE -->
<section class="bg-sand">
  <div class="mx-auto max-w-7xl px-4 py-20 md:py-28 grid md:grid-cols-2 gap-12 items-center">
    <figure class="relative mx-auto w-full max-w-md pt-10">
      <!-- cyan panel; Jacqui's cut-out sits on it with her head rising above the top edge -->
      <div class="relative aspect-[5/6] rounded-[2.5rem] bg-brand">
        <img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/06/jacqui-transparent-e1781953891633.png.webp" alt="Jacqui Cubis, founder and Registered BAS Agent" class="absolute bottom-0 left-1/2 h-[112%] w-auto max-w-none -translate-x-1/2 object-contain object-bottom">
      </div>
      <figcaption class="absolute -bottom-6 left-6 right-6 rounded-2xl bg-white px-5 py-4 shadow-xl ring-1 ring-black/5">
        <span class="block font-display font-semibold text-lg">Jacqui Cubis</span>
        <span class="text-sm text-ink/65">Founder and Registered BAS Agent · helping business owners since 2008</span>
      </figcaption>
    </figure>
    <div>
      <p class="eyebrow text-ink/70 mb-3">Why we work this way</p>
      <h2 class="font-display font-semibold text-4xl md:text-5xl leading-tight">You shouldn't need to be a bookkeeper to understand your own business.</h2>
      <p class="mt-5 text-lg text-ink/75">For years the job was to get the books done and send the reports. Our clients kept telling us the same thing: the part they valued most was someone taking the time to explain it. So that's now the centre of what we do, with accurate books underneath.</p>
      <p class="mt-4 text-lg text-ink/75">And we haven't forgotten why most people go into business in the first place: a better life for their family. Growing the business shouldn't mean missing dinner every night.</p>
      <ul class="mt-6 space-y-3 text-[17px]">
        <li class="flex gap-3"><span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span>Books kept right by Registered BAS Agents</li>
        <li class="flex gap-3"><span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span>A monthly walk-through in plain English</li>
        <li class="flex gap-3"><span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full bg-brand"></span>Agreed next steps, and someone who follows up</li>
      </ul>
    </div>
  </div>
</section>

<!-- WHO: two equal cards, photo on top (faces never under text), copy below -->
<section class="mx-auto max-w-7xl px-4 md:px-6 py-20 md:py-28">
  <p class="eyebrow text-ink/70 mb-3">Who we work with</p>
  <h2 class="font-display font-semibold text-4xl md:text-5xl leading-tight max-w-2xl">Built for trades, construction and manufacturing. Open to every business.</h2>
  <div class="mt-10 grid md:grid-cols-2 gap-5">
    <article class="flex flex-col overflow-hidden rounded-3xl bg-ink text-white">
      <img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/06/New-Project.jpg.webp" alt="Three team members laughing together over coffee" class="aspect-[16/9] w-full object-cover object-[50%_25%]">
      <div class="flex flex-1 flex-col p-7 md:p-9">
        <p class="eyebrow text-brand mb-2">Our core clients</p>
        <h3 class="font-display font-semibold text-2xl md:text-3xl">Trades, construction and manufacturing businesses with staff.</h3>
        <p class="mt-3 text-white/80">Owners who want to grow, and still have time for family.</p>
        <ul class="mt-5 space-y-2 text-[15px] text-white/90"><li class="flex gap-3"><svg class="mt-1 h-4 w-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg><span>Staff to pay, with payroll and super every cycle</span></li><li class="flex gap-3"><svg class="mt-1 h-4 w-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg><span>Numbers to read every week: wages, job margins, cash</span></li><li class="flex gap-3"><svg class="mt-1 h-4 w-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg><span>Trades, construction and manufacturing. We also work with any business.</span></li></ul>
        <div class="mt-auto pt-7"><a href="https://calendly.com/jacquicubis/chat-with-jacqui" target="_blank" rel="noopener" class="inline-block rounded-full bg-brand text-ink px-6 py-3 font-semibold hover:bg-white transition">Book a free clarity chat</a></div>
      </div>
    </article>
    <article class="flex flex-col overflow-hidden rounded-3xl bg-sand">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-06.webp')); ?>" alt="A tidy desk with a laptop, calculator and neat paperwork by a sunny window" class="aspect-[16/9] w-full object-cover">
      <div class="flex flex-1 flex-col p-7 md:p-9">
        <p class="eyebrow text-ink/60 mb-2">Just starting or still small?</p>
        <h3 class="font-display font-semibold text-2xl md:text-3xl">You're welcome here too.</h3>
        <p class="mt-3 text-ink/75">Not ready for ongoing support? A one-off Next-Stage Session gets you set up for what comes next.</p>
        <ul class="mt-5 space-y-2 text-[15px] text-ink/85"><li class="flex gap-3"><svg class="mt-1 h-4 w-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg><span>Where you are now, in plain English</span></li><li class="flex gap-3"><svg class="mt-1 h-4 w-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg><span>Where your books stand, and what the numbers show</span></li><li class="flex gap-3"><svg class="mt-1 h-4 w-4 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12l5 5L20 7"/></svg><span>The right software and set-up for the next stage</span></li></ul>
        <div class="mt-auto pt-7 flex flex-wrap items-center gap-x-5 gap-y-3">
          <a href="https://calendly.com/jacquicubis/chat-with-jacqui" target="_blank" rel="noopener" class="inline-block rounded-full bg-ink text-white px-6 py-3 font-semibold hover:bg-black transition">Book a Next-Stage Session</a>
          <a href="/clarity-check/" data-clarity-cta class="text-sm font-semibold underline underline-offset-4 hover:text-ink/70">Or take the 2-minute Clarity Check</a>
        </div>
      </div>
    </article>
  </div>
</section>

<!-- SERVICES (what we look after) -->
<section id="accountants" class="scroll-mt-48 bg-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-16 md:py-24 grid lg:grid-cols-[1.1fr_1fr] gap-10 items-center">
    <div>
      <p class="eyebrow text-ink/60 mb-3">Accountants and advisers</p>
      <h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">We work alongside your accountant, <span class="text-brand">not around them.</span></h2>
      <p class="mt-4 text-lg text-ink/80 max-w-xl">Good books make an accountant's job easier. We keep the records up to date and tidy, lodge BAS and payroll on time, and keep your accountant in the loop when you authorise us to. Many of our clients come to us through their accountant.</p>
      <div class="mt-7 flex flex-wrap gap-3">
        <a href="/accountants/" class="rounded-full bg-ink text-white px-6 py-3 font-semibold hover:bg-black transition">How we work with accountants</a>
        <a href="/contact-us/" class="rounded-full border-2 border-ink px-6 py-3 font-semibold hover:bg-ink hover:text-white transition">Refer a client</a>
      </div>
    </div>
    <div class="grid gap-4">
      <figure data-review="Joe Sharpe" data-excerpt="confidently referring my clients" hidden class="rounded-3xl bg-sand p-6">
        <div data-review-stars class="text-brand"></div>
        <blockquote data-review-text class="mt-2 text-lg"></blockquote>
        <figcaption class="mt-3 text-sm text-ink/70"><span data-review-name class="font-semibold"></span>, accountant · <span data-review-date></span> · <a data-review-link class="underline">Google review</a></figcaption>
      </figure>
      <figure data-review="Alan Lewis" data-excerpt="has helped many of my clients in keeping their records in order" hidden class="rounded-3xl bg-sand p-6">
        <div data-review-stars class="text-brand"></div>
        <blockquote data-review-text class="mt-2 text-lg"></blockquote>
        <figcaption class="mt-3 text-sm text-ink/70"><span data-review-name class="font-semibold"></span>, accountant · <span data-review-date></span> · <a data-review-link class="underline">Google review</a></figcaption>
      </figure>
    </div>
  </div>
</section>
<section id="services" class="bg-sand">
  <div class="mx-auto max-w-7xl px-4 py-20 md:py-28">
    <div class="grid md:grid-cols-2 gap-6 items-end">
      <div>
        <p class="eyebrow text-ink/70 mb-3">Services</p>
        <h2 class="font-display font-semibold text-4xl md:text-5xl leading-tight">What we look after for you.</h2>
      </div>
      <p class="text-lg text-ink/75">Every service comes with the same promise: we don't just do the work, we explain what it means for your business.</p>
    </div>
    <div class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <a href="/services/remote-bookkeeping-services/" class="group flex flex-col rounded-3xl bg-white p-7 ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand text-ink"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg></span>
        <h3 class="font-display font-semibold text-xl mt-5">Remote bookkeeping</h3>
        <p class="mt-2 text-[15px] text-ink/75">Transactions, reconciliations, bills and reports kept current in your Xero or QuickBooks file, with a plain-English summary of what changed.</p>
        <span class="mt-auto pt-5 text-sm font-semibold">Learn more <span class="inline-block transition group-hover:translate-x-1">→</span></span>
      </a>
      <a href="/services/registered-bas-agents/" class="group flex flex-col rounded-3xl bg-white p-7 ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand text-ink"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4"/><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/></svg></span>
        <h3 class="font-display font-semibold text-xl mt-5">BAS and IAS lodgement</h3>
        <p class="mt-2 text-[15px] text-ink/75">We prepare and lodge your BAS and IAS, flag questions before lodgement, and explain what you owe and why.</p>
        <span class="mt-auto pt-5 text-sm font-semibold">Learn more <span class="inline-block transition group-hover:translate-x-1">→</span></span>
      </a>
      <a href="/services/payroll-services/" class="group flex flex-col rounded-3xl bg-white p-7 ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand text-ink"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20c0-3 2.7-5 6-5s6 2 6 5"/><path d="M16 11h5M18.5 8.5v5"/></svg></span>
        <h3 class="font-display font-semibold text-xl mt-5">Payroll and STP</h3>
        <p class="mt-2 text-[15px] text-ink/75">Pay runs, super and Single Touch Payroll for businesses with staff, including multi-award businesses.</p>
        <span class="mt-auto pt-5 text-sm font-semibold">Learn more <span class="inline-block transition group-hover:translate-x-1">→</span></span>
      </a>
      <a href="/software/#cloud-accounting" class="group flex flex-col rounded-3xl bg-white p-7 ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand text-ink"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M7 18a4 4 0 010-8 5 5 0 019.6-1.5A3.5 3.5 0 1117.5 18z"/></svg></span>
        <h3 class="font-display font-semibold text-xl mt-5">Cloud accounting setup</h3>
        <p class="mt-2 text-[15px] text-ink/75">Xero, QuickBooks and Dext set up or moved over, matched to how you already run the business.</p>
        <span class="mt-auto pt-5 text-sm font-semibold">Learn more <span class="inline-block transition group-hover:translate-x-1">→</span></span>
      </a>
      <a href="/services/rescue-bookkeeping-services/" class="group flex flex-col rounded-3xl bg-white p-7 ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand text-ink"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 8v4l3 2"/><circle cx="12" cy="12" r="9"/></svg></span>
        <h3 class="font-display font-semibold text-xl mt-5">Rescue and catch-up</h3>
        <p class="mt-2 text-[15px] text-ink/75">Books behind or a bookkeeper gone? We review the file, work through the catch-up and tell you what still needs attention.</p>
        <span class="mt-auto pt-5 text-sm font-semibold">Learn more <span class="inline-block transition group-hover:translate-x-1">→</span></span>
      </a>
      <a href="/services/start-up-business-training/" class="group flex flex-col rounded-3xl bg-white p-7 ring-1 ring-black/5 hover:ring-brand hover:shadow-lg transition">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand text-ink"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 20l4-4M14 4l6 6-8 8-6-6z"/><path d="M14 10l-4 4"/></svg></span>
        <h3 class="font-display font-semibold text-xl mt-5">Start-up setup and training</h3>
        <p class="mt-2 text-[15px] text-ink/75">Setting up a new business the right way, and showing you how to read your own numbers from day one.</p>
        <span class="mt-auto pt-5 text-sm font-semibold">Learn more <span class="inline-block transition group-hover:translate-x-1">→</span></span>
      </a>
    </div>
  </div>
</section>

<!-- CLARITY CHECK: entry to the quiz funnel (replaces the old 'Not sure what to hand over?' assessment) -->
<section id="clarity-check" class="scroll-mt-28 bg-brand text-ink">
  <!-- Jacqui stands taller than the band, so her head rises above its top edge -->
  <div class="relative mx-auto max-w-7xl px-4 md:px-6">
    <div class="py-14 md:py-20 md:pr-[26rem]">
      <p class="eyebrow text-ink/70 mb-3">Free · 2 minutes · no sign-up</p>
      <h2 class="font-display font-semibold text-4xl md:text-5xl leading-tight max-w-2xl">How clear are your numbers, really?</h2>
      <p class="mt-4 text-lg text-ink/80 max-w-xl">Answer 9 quick questions and get your clarity score, what it means, and which plan fits your business. Accountants can check on behalf of a client.</p>
      <a href="/clarity-check/" class="mt-7 inline-block rounded-full bg-ink text-white px-7 py-3.5 font-semibold hover:bg-black transition">Start the Clarity Check</a>
    </div>
    <img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/06/jacqui-transparent-e1781953891633.png.webp" alt="Jacqui Cubis, founder" class="hidden md:block absolute bottom-0 right-6 h-[calc(100%+4rem)] w-auto">
  </div>
</section>

<!-- PLANS (staircase) -->
<section id="plans" class="bg-ink text-white">
  <div class="mx-auto max-w-7xl px-4 py-20 md:py-28">
    <p class="eyebrow text-brand mb-3">Ways to work with us</p>
    <h2 class="font-display font-semibold text-4xl md:text-5xl max-w-2xl leading-tight">Start with the foundation. Climb as you grow.</h2>
    <div class="mt-14 grid md:grid-cols-3 gap-5 items-end">
      <article class="rounded-3xl bg-white/5 ring-1 ring-white/15 p-7 md:min-h-[22rem] flex flex-col">
        <p class="font-mono text-brand text-sm">Step 1</p>
        <h3 class="font-display font-semibold text-2xl mt-1">Foundation</h3>
        <p class="text-white/70 mt-1">Books done right</p>
        <ul class="mt-5 space-y-2 text-[15px] text-white/85"><li>Bookkeeping and reconciliations</li><li>BAS and IAS lodgement</li><li>Payroll and STP</li><li>Xero, QuickBooks and Dext</li></ul>
        <p class="mt-auto pt-6 text-sm text-white/55">You can trust the numbers.</p>
      </article>
      <article class="rounded-3xl bg-white text-ink p-7 md:min-h-[26rem] flex flex-col relative">
        <span class="absolute -top-3 right-6 rounded-full bg-brand text-ink text-xs font-semibold px-3 py-1">Most popular</span>
        <p class="font-mono text-ink/70 text-sm">Step 2</p>
        <h3 class="font-display font-semibold text-2xl mt-1">Clarity</h3>
        <p class="text-ink/60 mt-1">Numbers you understand</p>
        <ul class="mt-5 space-y-2 text-[15px] text-ink/85"><li>Everything in Foundation</li><li>Monthly 30-minute review call</li><li>One-page plain-English summary</li><li>Agreed next steps, followed up</li></ul>
        <p class="mt-auto pt-6 text-sm text-ink/55">You know what changed and why.</p>
      </article>
      <article class="rounded-3xl bg-brand text-ink p-7 md:min-h-[30rem] flex flex-col">
        <p class="font-mono text-ink/70 text-sm">Step 3</p>
        <h3 class="font-display font-semibold text-2xl mt-1">Growth</h3>
        <p class="text-ink/70 mt-1">A plan, not just a report</p>
        <ul class="mt-5 space-y-2 text-[15px]"><li>Everything in Clarity</li><li>Cash-flow forecast</li><li>Quarterly planning session</li><li>Systems and process review</li></ul>
        <p class="mt-auto pt-6 text-sm text-ink/70">You're ready for the next stage.</p>
      </article>
    </div>
    <p class="mt-8 text-sm text-white/50">Draft tier names and scope, to be confirmed. We're Registered BAS Agents, not tax agents: for tax advice, speak to your tax agent.</p>
  </div>
</section>

<!-- MONTH (timeline) -->
<section id="month" class="mx-auto max-w-7xl px-4 py-20 md:py-28">
  <p class="eyebrow text-ink/70 mb-3">How a month works</p>
  <h2 class="font-display font-semibold text-4xl md:text-5xl max-w-2xl leading-tight">A steady rhythm, so nothing catches you off guard.</h2>
  <ol class="relative mt-14 grid md:grid-cols-4 gap-10 md:gap-6">
    <span class="hidden md:block absolute left-0 right-0 top-[1.15rem] h-0.5 bg-ink/15" aria-hidden="true"></span>
    <li class="relative"><span class="relative z-10 grid h-10 w-10 place-items-center rounded-full bg-ink text-white font-mono text-sm">1</span><p class="eyebrow text-ink/70 mt-4">Week 1</p><h3 class="font-display font-semibold text-2xl">Close</h3><p class="mt-2 text-[15px] text-ink/75">We reconcile, process bills and payroll, and chase anything missing.</p></li>
    <li class="relative"><span class="relative z-10 grid h-10 w-10 place-items-center rounded-full bg-ink text-white font-mono text-sm">2</span><p class="eyebrow text-ink/70 mt-4">Week 2</p><h3 class="font-display font-semibold text-2xl">Explain</h3><p class="mt-2 text-[15px] text-ink/75">A one-page summary: what changed, why, and what to watch.</p></li>
    <li class="relative"><span class="relative z-10 grid h-10 w-10 place-items-center rounded-full bg-brand text-ink font-mono text-sm">3</span><p class="eyebrow text-ink/70 mt-4">Week 3</p><h3 class="font-display font-semibold text-2xl">Decide</h3><p class="mt-2 text-[15px] text-ink/75">A 30-minute call. Questions answered, next steps agreed.</p></li>
    <li class="relative"><span class="relative z-10 grid h-10 w-10 place-items-center rounded-full bg-ink text-white font-mono text-sm">4</span><p class="eyebrow text-ink/70 mt-4">Week 4</p><h3 class="font-display font-semibold text-2xl">Act</h3><p class="mt-2 text-[15px] text-ink/75">We follow up on what was agreed and prepare for lodgement dates.</p></li>
  </ol>
</section>

<!-- CLIENT STORIES: results, kept separate from reviews -->
<section id="stories" class="bg-sand">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-20 md:py-28">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div>
        <p class="eyebrow text-ink/60 mb-3">Client stories</p>
        <h2 class="font-display font-semibold text-4xl md:text-5xl leading-tight max-w-2xl">Real results, in their words.</h2>
      </div>
      <a href="/client-stories/" class="rounded-full border-2 border-ink px-6 py-3 font-semibold hover:bg-ink hover:text-white transition">All client stories</a>
    </div>
    <!-- featured client story (full page: case-study.html) -->
    <a href="/client-stories/lauren-parry/" class="group mt-10 grid overflow-hidden rounded-3xl bg-white text-ink shadow-sm ring-1 ring-black/5 md:grid-cols-[1.1fr_1fr]">
      <img loading="lazy" decoding="async" src="<?php echo esc_url(get_theme_file_uri('assets/img/hero/abb-hero-03.webp')); ?>" alt="Receipts lifting off a desk into a neat stack beside a laptop" class="h-64 w-full object-cover md:h-full transition duration-700 group-hover:scale-[1.03]">
      <div class="flex flex-col p-7 md:p-10">
        <p class="eyebrow text-ink/55">Client story</p>
        <h3 class="mt-2 font-display font-semibold text-2xl md:text-3xl leading-tight">From messy books to a business focused on growth.</h3>
        <p class="mt-3 text-ink/75">"When I started my business three years ago, my books were a mess and my understanding of accounting was minimal."</p>
        <p class="mt-2 text-sm text-ink/55">Lauren Parry, client since the business started</p>
        <div class="mt-5 flex flex-wrap gap-2 text-xs font-semibold">
          <span class="rounded-full bg-sand px-3 py-1">Books: a mess → accurate</span>
          <span class="rounded-full bg-sand px-3 py-1">Focus: back on growth</span>
        </div>
        <span class="mt-auto pt-6 font-semibold">Read Lauren's story <span class="inline-block transition group-hover:translate-x-1">→</span></span>
      </div>
    </a>
  </div>
</section>

<!-- PROOF -->
<section id="proof" class="bg-ink text-white">
  <div class="mx-auto max-w-7xl px-4 py-20 md:py-28">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div>
        <p class="eyebrow text-brand mb-3">What clients say</p>
        <h2 class="font-display font-semibold text-4xl md:text-5xl max-w-2xl leading-tight">Real reviews from Google.</h2>
      </div>
      <a href="https://www.google.com/search?q=About+Business+Bookkeeping+Wyong+reviews" class="flex items-center gap-3 rounded-2xl bg-white text-ink px-5 py-3 hover:bg-sand transition">
        <svg width="28" height="28" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg>
        <span class="leading-tight"><span class="block font-semibold" id="reviewCount">Google reviews</span><span class="text-sm text-ink/60">Read them all on Google</span></span>
      </a>
    </div>
    <!-- On WordPress, the Trustindex Google-reviews widget renders here (hidden) and the carousel reads it,
         so new Google reviews appear without anyone editing this page. -->
    <div id="ti-source" hidden><?php abb_reviews_source(); ?></div>

    <div class="relative mt-12" role="region" aria-roledescription="carousel" aria-label="Google reviews">
      <div id="reviews" class="no-bar flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth pb-4"></div>
      <div class="mt-6 flex items-center justify-between gap-4">
        <div id="revDots" class="flex flex-wrap gap-2"></div>
        <div class="flex gap-2">
          <button id="revPrev" class="grid h-11 w-11 place-items-center rounded-full border border-white/30 hover:bg-white hover:text-ink transition" aria-label="Previous reviews"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg></button>
          <button id="revNext" class="grid h-11 w-11 place-items-center rounded-full bg-brand text-ink hover:bg-white transition" aria-label="Next reviews"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 6l6 6-6 6"/></svg></button>
        </div>
      </div>
    </div>
    <p id="revNote" class="mt-4 text-sm text-white/50"></p>

  </div>
</section>

<!-- FAQ -->
<section id="faq" class="mx-auto max-w-3xl px-4 py-20 md:py-28">
  <p class="eyebrow text-ink/70 mb-3">Frequently asked</p>
  <h2 class="font-display font-semibold text-4xl">Questions that come up in the first call.</h2>
  <div class="mt-8 divide-y divide-black/10 border-y border-black/10">
    <details class="faq py-5"><summary class="flex justify-between gap-4 cursor-pointer list-none font-medium text-lg">Can't I just use AI to do my own bookkeeping?<span class="plus text-2xl leading-none text-ink transition-transform">+</span></summary><p class="mt-3 text-ink/75">You can use it for a lot of the data entry, and we use software for the same work. What it can't do is know your business, take responsibility for your BAS, or sit down with you and explain what changed and what it means. That's the part we do.</p></details>
    <details class="faq py-5"><summary class="flex justify-between gap-4 cursor-pointer list-none font-medium text-lg">What do I get each month?<span class="plus text-2xl leading-none text-ink transition-transform">+</span></summary><p class="mt-3 text-ink/75">Up-to-date books, lodgements when they're due, a one-page summary in plain English and a 30-minute review call where we agree next steps (Clarity and Growth).</p></details>
    <details class="faq py-5"><summary class="flex justify-between gap-4 cursor-pointer list-none font-medium text-lg">I'm a small business. Is this for me?<span class="plus text-2xl leading-none text-ink transition-transform">+</span></summary><p class="mt-3 text-ink/75">Yes. If you're not ready for ongoing support, a Next-Stage Session helps you see where your books and software set-up stand.</p></details>
    <details class="faq py-5"><summary class="flex justify-between gap-4 cursor-pointer list-none font-medium text-lg">Do you give tax advice?<span class="plus text-2xl leading-none text-ink transition-transform">+</span></summary><p class="mt-3 text-ink/75">We're Registered BAS Agents. We can liaise with your tax agent when you authorise us to, but for tax advice you should speak to your tax agent.</p></details>
    <details class="faq py-5"><summary class="flex justify-between gap-4 cursor-pointer list-none font-medium text-lg">Do I need to be on the Central Coast?<span class="plus text-2xl leading-none text-ink transition-transform">+</span></summary><p class="mt-3 text-ink/75">No. We work remotely with clients across Sydney, the Central Coast and the rest of Australia.</p></details>
  </div>
</section>

<!-- FINAL CTA -->
<section id="book" class="bg-ink text-white">
  <div class="mx-auto max-w-7xl px-4 py-20 md:py-28 grid md:grid-cols-2 gap-12 items-center">
   <div>
    <p class="eyebrow text-brand mb-4">More time for your business and family</p>
    <h2 class="font-display font-semibold text-4xl md:text-5xl leading-tight">Not sure what your numbers are telling you?</h2>
    <p class="mt-5 text-lg text-white/85 max-w-xl">Book a free chat. Tell us what you're looking at, and we'll explain what the numbers mean in plain English, so you can run the business without giving up your evenings and weekends.</p>
    <div class="mt-9 flex flex-wrap gap-3">
      <a href="https://calendly.com/jacquicubis/chat-with-jacqui" class="rounded-full bg-brand text-ink px-8 py-3.5 font-semibold hover:bg-white transition">Book a free clarity chat</a>
      <a href="tel:1300710863" class="rounded-full border border-white/50 px-8 py-3.5 font-medium hover:bg-white/10 transition">Call 1300 710 863</a>
    </div>
   </div>
   <div class="relative">
     <div class="absolute inset-0 translate-x-2.5 translate-y-2.5 rounded-[2rem] bg-brand" aria-hidden="true"></div>
     <img loading="lazy" decoding="async" src="https://aboutbusinessbooks.com.au/wp-content/uploads/2026/05/1.jpg" alt="The team working together around a table with laptops" class="relative aspect-[4/3] w-full rounded-[2rem] object-cover object-top">
   </div>
  </div>
</section>
</main>
<?php get_footer();
