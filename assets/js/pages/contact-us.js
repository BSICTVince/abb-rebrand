// Enquiry form (preview). On WordPress this is the existing WPForms form: entries saved in WordPress,
  // emailed to hello@aboutbusinessbooks.com.au with subject "New website enquiry - [First name] - [Business name]",
  // auto-reply to the sender, Turnstile + honeypot against spam.
  (function () {
    const f = document.getElementById('enquiry'); if (!f) return;
    const msg = document.getElementById('enquiryMsg');
    f.addEventListener('submit', e => {
      e.preventDefault();
      if (f.website.value) return;                                   // honeypot filled: a bot
      const missing = [];
      if (!f.first.value.trim()) missing.push('first name');
      if (!/^\S+@\S+\.\S+$/.test(f.email.value)) missing.push('a valid email');
      if (!f.phone.value.trim()) missing.push('phone');
      if (!f.querySelector('input[name=help]:checked')) missing.push('what you need help with');
      if (!f.consent.checked) missing.push('consent');
      if (missing.length) { msg.textContent = 'Please add ' + missing.join(', ') + '.'; msg.className = 'mt-3 text-center text-sm text-red-700'; return; }
      const btn = f.querySelector('button[type=submit], button:not([type])'); if (btn) btn.disabled = true;
      msg.textContent = 'Sending...'; msg.className = 'mt-3 text-center text-sm text-ink/70';
      ABB.send('abb_enquiry', ABB.formData(f)).then(r => {
        msg.textContent = r.message; msg.className = 'mt-3 text-center text-sm ' + (r.ok ? 'text-ink/80 font-semibold' : 'text-red-700');
        if (r.ok) f.reset(); if (btn) btn.disabled = false;
      });
    });
  })();
