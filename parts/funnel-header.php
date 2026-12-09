<!-- funnel header: logo, progress, exit. No full menu, so nothing pulls people out halfway. -->
<header class="bg-white border-b border-black/5">
  <div class="mx-auto max-w-3xl px-4 h-16 flex items-center justify-between gap-4">
    <button id="back" class="invisible -ml-2 p-2 rounded-full hover:bg-sand" aria-label="Previous question">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <a href="/" class="leading-none text-center" aria-label="About Business Bookkeeping home">
      <span class="block font-mono text-[8px] tracking-[0.35em]">ABOUT</span>
      <span class="font-display font-bold text-xl">business</span><span class="font-display font-semibold text-xl text-brand">bookkeeping</span>
    </a>
    <span id="stepCount" class="font-mono text-xs text-ink/50 w-10 text-right"></span>
  </div>
  <div class="h-1 bg-black/5"><div id="bar" class="h-full bg-brand transition-all duration-500" style="width:0"></div></div>
</header>
