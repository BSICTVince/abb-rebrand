(function () {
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
  })();
