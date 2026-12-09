// Content Hub search: one box across articles, guides and knowledge-base lessons
  (function () {
    const q = document.getElementById('hubSearch'); if (!q) return;
    const box = document.getElementById('hubResults'), items = [...box.querySelectorAll('.hub-item')], count = document.getElementById('hubCount');
    q.addEventListener('input', () => {
      const toks = s => s.toLowerCase().split(/[^a-z0-9]+/).filter(Boolean);
      const hit = (text, ws) => { const t = toks(text); return ws.every(w => w.length <= 3 ? t.includes(w) : t.some(x => x.startsWith(w))); };
      const words = toks(q.value);
      box.hidden = !words.length;
      let n = 0;
      items.forEach(li => { const ok = words.length && hit(li.dataset.search, words); li.hidden = !ok; if (ok) n++; });
      count.textContent = n ? `${n} result${n === 1 ? '' : 's'}` : 'No matches. Try another word, or ask us on the Contact page.';
    });
  })();
