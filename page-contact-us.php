<?php
/**
 * Template Name: Contact Us
 * Applies automatically to the page with slug "contact-us" (or pick it from Page Attributes).
 * Generated from the preview file contact.html by tools/convert.py.
 */
abb_page('contact-us');
get_header();
?>
<main id="main">
<!-- HERO -->
<section class="bg-black text-white">
  <div class="mx-auto max-w-7xl px-4 md:px-6 py-14 md:py-20">
    <nav class="text-sm text-white/60" aria-label="Breadcrumb"><a href="/" class="hover:text-white">Home</a> <span class="mx-2">/</span> Contact Us</nav>
    <h1 class="mt-6 font-display font-semibold text-4xl sm:text-5xl lg:text-6xl leading-[1.05] max-w-3xl">Contact About Business Bookkeeping. <span class="text-brand">Let's talk about your numbers.</span></h1>
    <p class="mt-5 text-lg text-white/85 max-w-xl">Send an enquiry, book a free chat, or call us. Registered BAS Agents helping businesses in Sydney, the Central Coast and beyond.</p>
  </div>
</section>

<section class="mx-auto max-w-7xl px-4 md:px-6 py-14 md:py-20 grid lg:grid-cols-[1.35fr_1fr] gap-8 items-start">

  <!-- ENQUIRY FORM: same fields as the live WPForms form; on WordPress this is the real WPForms shortcode -->
  <form id="enquiry" class="min-w-0 rounded-3xl bg-white p-7 md:p-10 ring-1 ring-black/10 shadow-sm" novalidate>
    <h2 class="font-display font-semibold text-3xl">Send us an enquiry</h2>
    <p class="mt-2 text-ink/65">Tell us a little about your business and what you need. Fields marked * are required.</p>

    <div class="mt-7 grid sm:grid-cols-2 gap-4">
      <label class="block"><span class="text-sm font-semibold">First name *</span><input name="first" required autocomplete="given-name" class="mt-1 w-full rounded-xl border-2 border-black/10 px-4 py-3 outline-none focus:border-brand"></label>
      <label class="block"><span class="text-sm font-semibold">Business name</span><input name="business" autocomplete="organization" class="mt-1 w-full rounded-xl border-2 border-black/10 px-4 py-3 outline-none focus:border-brand"></label>
      <label class="block"><span class="text-sm font-semibold">Email *</span><input name="email" type="email" required autocomplete="email" class="mt-1 w-full rounded-xl border-2 border-black/10 px-4 py-3 outline-none focus:border-brand"></label>
      <label class="block"><span class="text-sm font-semibold">Phone *</span><input name="phone" type="tel" required autocomplete="tel" class="mt-1 w-full rounded-xl border-2 border-black/10 px-4 py-3 outline-none focus:border-brand"></label>
      <!-- honeypot: hidden from people, bots fill it in -->
      <label class="hidden" aria-hidden="true">Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <fieldset class="mt-6">
      <legend class="text-sm font-semibold">What do you need help with? *</legend>
      <p class="text-sm text-ink/55">Select all that apply.</p>
      <div class="mt-3 grid sm:grid-cols-2 gap-2">
        <label class="flex items-center gap-3 rounded-xl border-2 border-black/10 px-4 py-3 has-[:checked]:border-brand has-[:checked]:bg-brand/10"><input type="checkbox" name="help" value="Bookkeeping" class="h-4 w-4 accent-[#0cb4da]">Bookkeeping</label>
        <label class="flex items-center gap-3 rounded-xl border-2 border-black/10 px-4 py-3 has-[:checked]:border-brand has-[:checked]:bg-brand/10"><input type="checkbox" name="help" value="BAS / IAS" class="h-4 w-4 accent-[#0cb4da]">BAS / IAS</label>
        <label class="flex items-center gap-3 rounded-xl border-2 border-black/10 px-4 py-3 has-[:checked]:border-brand has-[:checked]:bg-brand/10"><input type="checkbox" name="help" value="Payroll & super" class="h-4 w-4 accent-[#0cb4da]">Payroll &amp; super</label>
        <label class="flex items-center gap-3 rounded-xl border-2 border-black/10 px-4 py-3 has-[:checked]:border-brand has-[:checked]:bg-brand/10"><input type="checkbox" name="help" value="Catch-up / rescue" class="h-4 w-4 accent-[#0cb4da]">Catch-up / rescue</label>
        <label class="flex items-center gap-3 rounded-xl border-2 border-black/10 px-4 py-3 has-[:checked]:border-brand has-[:checked]:bg-brand/10"><input type="checkbox" name="help" value="Software setup" class="h-4 w-4 accent-[#0cb4da]">Software setup</label>
        <label class="flex items-center gap-3 rounded-xl border-2 border-black/10 px-4 py-3 has-[:checked]:border-brand has-[:checked]:bg-brand/10"><input type="checkbox" name="help" value="Not sure yet" class="h-4 w-4 accent-[#0cb4da]">Not sure yet</label>
      </div>
    </fieldset>

    <div class="mt-6 grid sm:grid-cols-2 gap-4">
      <label class="block"><span class="text-sm font-semibold">What software do you use?</span>
        <select name="software" class="mt-1 w-full rounded-xl border-2 border-black/10 bg-white px-4 py-3 outline-none focus:border-brand">
          <option value="">Select your software</option><option>Xero</option><option>QuickBooks</option><option>Other</option><option>None yet</option>
        </select></label>
      <label class="block"><span class="text-sm font-semibold">Best way to reach you</span>
        <select name="reach" class="mt-1 w-full rounded-xl border-2 border-black/10 bg-white px-4 py-3 outline-none focus:border-brand">
          <option value="">Choose one</option><option>Phone</option><option>Email</option>
        </select></label>
    </div>

    <label class="mt-6 block"><span class="text-sm font-semibold">Anything else?</span>
      <textarea name="message" rows="4" class="mt-1 w-full rounded-xl border-2 border-black/10 px-4 py-3 outline-none focus:border-brand"></textarea>
      <span class="mt-1 block text-sm text-ink/55">Please don't include TFNs, bank details or passwords.</span></label>

    <label class="mt-6 flex gap-3 text-[15px]"><input type="checkbox" name="consent" required class="mt-1 h-4 w-4 shrink-0 accent-[#0cb4da]"><span>I agree to About Business Bookkeeping contacting me about my enquiry. <a href="https://aboutbusinessbooks.com.au/privacy-policy/" class="underline underline-offset-2">Read our Privacy Policy</a>. *</span></label>

    <!-- On WordPress: Cloudflare Turnstile (or reCAPTCHA) renders here -->
    <button class="mt-7 w-full rounded-full bg-brand text-ink py-4 font-semibold hover:bg-ink hover:text-white transition">Send enquiry</button>
    <p id="enquiryMsg" class="mt-3 text-center text-sm" role="status"></p>
  </form>

  <!-- OTHER WAYS + REASSURANCE -->
  <aside class="min-w-0 space-y-5">
    <div class="rounded-3xl bg-ink text-white p-7">
      <p class="eyebrow text-brand mb-2">Prefer to talk now?</p>
      <h2 class="font-display font-semibold text-2xl">Book a free clarity chat</h2>
      <p class="mt-2 text-white/80">Pick a time that suits you. Tell us what you're looking at, and we'll explain what the numbers mean in plain English.</p>
      <a href="https://calendly.com/jacquicubis/chat-with-jacqui" target="_blank" rel="noopener" class="mt-5 block rounded-full bg-brand text-ink py-3.5 text-center font-semibold hover:bg-white transition">Book a time</a>
    </div>

    <address class="not-italic rounded-3xl bg-sand p-7 space-y-4">
      <a href="tel:1300710863" class="flex items-center gap-4 group"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2"/></svg></span><span><span class="eyebrow block text-ink/50">Call us</span><span class="text-lg font-semibold group-hover:underline">1300 710 863</span></span></a>
      <a href="mailto:hello@aboutbusinessbooks.com.au" class="flex min-w-0 items-center gap-4 group"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="M4 7l8 6 8-6"/></svg></span><span class="min-w-0"><span class="eyebrow block text-ink/50">Email us</span><span class="block truncate text-lg font-semibold group-hover:underline">hello@aboutbusinessbooks.com.au</span></span></a>
      <div class="flex items-center gap-4"><span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-white"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 0114 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span><span class="eyebrow block text-ink/50">Office</span><span class="font-semibold">Nexus Smart Hub, 3 Amy Close, Wyong NSW 2259</span><span class="block text-sm text-ink/60">Working remotely with clients across Australia</span></span></div>
    </address>

    <div class="rounded-3xl ring-1 ring-black/10 p-7">
      <p class="eyebrow text-ink/50 mb-3">What happens next</p>
      <ol class="space-y-3 text-[15px]">
        <li class="flex gap-3"><span class="font-mono text-brand">01</span>We read your enquiry and get back to you the way you prefer.</li>
        <li class="flex gap-3"><span class="font-mono text-brand">02</span>A short chat about your business and what you need.</li>
        <li class="flex gap-3"><span class="font-mono text-brand">03</span>A clear proposal: what we'd look after, and what it costs.</li>
      </ol>
    </div>

    <div class="rounded-3xl bg-brand/15 p-7">
      <p class="font-semibold">Not sure what you need yet?</p>
      <p class="mt-1 text-[15px] text-ink/75">The 2-minute Clarity Check shows which plan fits first.</p>
      <a href="/clarity-check/" data-clarity-cta class="mt-3 inline-block font-semibold underline underline-offset-4">Take the Clarity Check</a>
    </div>

    <figure data-review="Joe Sharpe" data-excerpt="confidently referring my clients" hidden class="rounded-3xl bg-white p-6 ring-1 ring-black/10">
      <div data-review-stars class="text-[#FBBC04]"></div>
      <blockquote data-review-text class="mt-2 text-[15px] text-ink/85"></blockquote>
      <figcaption class="mt-3 text-sm text-ink/55"><span data-review-name></span>, accountant · <a data-review-link class="underline underline-offset-2"><span data-review-count>Google reviews</span></a></figcaption>
    </figure>
  </aside>
</section>
<!-- MAP: where we are (also helps local search) -->
<section id="location" class="mx-auto max-w-7xl px-4 md:px-6 pb-16 md:pb-24">
  <div class="grid lg:grid-cols-[1fr_2fr] gap-8 items-center">
    <div>
      <p class="eyebrow text-ink/60 mb-3">Find us</p>
      <h2 class="font-display font-semibold text-3xl md:text-4xl leading-tight">Our office in Wyong, on the Central Coast.</h2>
      <p class="mt-4 text-lg text-ink/75">Visits by appointment. Most clients work with us remotely, across Sydney, the Central Coast and the rest of Australia.</p>
    </div>
    <div class="overflow-hidden rounded-3xl ring-1 ring-black/10 bg-sand">
      <iframe src="https://www.google.com/maps?q=3+Amy+Close%2C+Wyong+NSW+2259%2C+Australia&z=16&output=embed" title="Map: About Business Bookkeeping, Nexus Smart Hub, 3 Amy Close, Wyong NSW 2259" class="block w-full h-[22rem] md:h-[26rem] border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      <div class="flex flex-wrap items-center justify-between gap-3 bg-white px-5 py-4">
        <p class="text-[15px]"><span class="font-semibold">About Business Bookkeeping</span><br><span class="text-ink/65">Nexus Smart Hub, 3 Amy Close, Wyong NSW 2259</span></p>
        <div class="flex flex-wrap gap-2">
          <a href="https://www.google.com/maps/dir/?api=1&destination=About+Business+Bookkeeping%2C+Nexus+Smart+Hub%2C+3+Amy+Close%2C+Wyong+NSW+2259" target="_blank" rel="noopener" class="rounded-full bg-ink text-white px-5 py-2.5 text-sm font-semibold hover:bg-black transition">Get directions</a>
          <a href="https://www.google.com/maps/search/?api=1&query=About+Business+Bookkeeping%2C+Nexus+Smart+Hub%2C+3+Amy+Close%2C+Wyong+NSW+2259" target="_blank" rel="noopener" class="rounded-full border-2 border-ink px-5 py-2 text-sm font-semibold hover:bg-ink hover:text-white transition">Open in Google Maps</a>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Google reviews: Trustindex widget renders here (hidden); reviews.js reads it -->
<div id="ti-source" hidden><?php abb_reviews_source(); ?></div>
</main>
<?php get_footer();
