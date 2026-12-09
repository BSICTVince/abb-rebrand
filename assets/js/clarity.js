/* "Free Clarity Check" buttons.
 *
 * Homepage: the button scrolls to the Clarity Check section (#clarity-check).
 * Every other page: the button opens a pop-up showing the same content as that section,
 * so visitors know what the check is before they start it.
 *
 * Mark a link with data-clarity-cta (its href stays /clarity-check/, so it still works without JavaScript).
 * Keep CONTENT word-for-word in step with the homepage section.
 */
(function () {
  const CONTENT = {
    eyebrow: 'Free · 2 minutes · no sign-up',
    title: 'How clear are your numbers, really?',
    text: 'Answer 9 quick questions and get your clarity score, what it means, and the next step that fits your business. Accountants can check on behalf of a client.',
    start: 'Start the Clarity Check',
    image: 'https://aboutbusinessbooks.com.au/wp-content/uploads/2026/06/jacqui-transparent-e1781953891633.png.webp'
  };
  const section = document.getElementById('clarity-check');
  let dialog;

  function build() {
    dialog = document.createElement('dialog');
    dialog.setAttribute('aria-labelledby', 'clarityTitle');
    dialog.className = 'clarity-dialog m-auto w-[min(92vw,56rem)] overflow-hidden rounded-3xl bg-brand p-0 text-ink shadow-2xl';
    dialog.innerHTML = `
      <div class="relative grid md:grid-cols-[1fr_auto] items-end">
        <button type="button" data-close class="absolute right-4 top-4 z-10 grid h-10 w-10 place-items-center rounded-full bg-white/70 hover:bg-white" aria-label="Close">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <div class="p-8 md:p-12">
          <p class="eyebrow text-ink/70 mb-3">${CONTENT.eyebrow}</p>
          <h2 id="clarityTitle" class="font-display font-semibold text-3xl md:text-5xl leading-tight">${CONTENT.title}</h2>
          <p class="mt-4 text-lg text-ink/80 max-w-xl">${CONTENT.text}</p>
          <div class="mt-7 flex flex-wrap items-center gap-4">
            <a href="/clarity-check/" class="rounded-full bg-ink text-white px-7 py-3.5 font-semibold hover:bg-black transition">${CONTENT.start}</a>
            <button type="button" data-close class="font-semibold underline underline-offset-4">Not now</button>
          </div>
        </div>
        <img src="${CONTENT.image}" alt="Jacqui Cubis, founder" class="hidden md:block h-[20rem] w-auto self-end pr-6">
      </div>`;
    document.body.appendChild(dialog);
    dialog.querySelectorAll('[data-close]').forEach(b => b.addEventListener('click', () => dialog.close()));
    // click on the dimmed backdrop closes it
    dialog.addEventListener('click', e => { if (e.target === dialog) dialog.close(); });
  }

  document.addEventListener('click', e => {
    const a = e.target.closest('[data-clarity-cta]');
    if (!a) return;
    e.preventDefault();
    if (section) {
      section.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'start' });
      document.getElementById('mobileNav')?.classList.add('hidden');
      return;
    }
    if (!dialog) build();
    dialog.showModal();
    dialog.querySelector('a[href="/clarity-check/"]').focus();
  });
})();
