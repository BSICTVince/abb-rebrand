// knowledge base search (filters the list as you type)
  (function () {
    const q = document.getElementById('kbSearch'); if (!q) return;
    q.addEventListener('input', () => {
      const v = q.value.trim().toLowerCase(); let any = 0;
      document.querySelectorAll('.kb-topic').forEach(t => {
        let shown = 0;
        t.querySelectorAll('.kb-item').forEach(li => { const ok = !v || li.textContent.toLowerCase().includes(v); li.hidden = !ok; if (ok) shown++; });
        t.hidden = !shown; any += shown;
      });
      document.getElementById('kbNone').classList.toggle('hidden', any > 0);
    });
  })();
