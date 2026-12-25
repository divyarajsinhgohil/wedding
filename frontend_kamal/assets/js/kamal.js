/* Kamal theme: the lotus is the plan. One petal per service; the checkbox list is the source of truth.
   Motion idea: everything rises out of the pond and opens. Nothing moves for visitors who asked their
   device for reduced motion, and the "Pause animation" button stops the rest. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const rupees = n => '₹' + n.toLocaleString('en-IN');
  const plural = n => n + (n === 1 ? ' service' : ' services');
  const root = document.documentElement;
  const calm = matchMedia('(prefers-reduced-motion: reduce)');
  const lively = () => !calm.matches && !root.classList.contains('still');

  const ICONS = {
    venue: '<path d="M4 42h40M7 42V23h8v19M33 42V23h8v19M7 23l4-6 4 6M33 23l4-6 4 6M15 26h18M24 6V3M24 6c-6 4-9 8-9 13v7h18v-7c0-5-3-9-9-13zM20 42v-7a4 4 0 0 1 8 0v7"/>',
    mandap: '<path d="M5 19C11 8 37 8 43 19zM24 10V5M5 19c0 5 7.500 5 7.500 0 0 5 7.500 5 7.500 0 0 5 8 5 8 0 0 5 7.500 5 7.500 0 0 5 7.500 5 7.500 0M8 24v18M40 24v18M17 42h14l-2-5H19zM24 37c-5-3-2-6 0-9 2 3 5 6 0 9z"/>',
    camera: '<path d="M5 15h9l3-5h14l3 5h9v25H5z"/><circle cx="24" cy="27" r="8"/><path d="M37 20.500h.01"/>',
    food: '<path d="M7 22h34M10 22c-3 11 3 20 14 20s17-9 14-20M4 27h5M39 27h5M16 16c-3-3 3-5 0-9M24 16c-3-3 3-5 0-9M32 16c-3-3 3-5 0-9"/>',
    makeup: '<path d="M16 25h16v18H16zM16 32h16M19 25v-8h10v8M19 17v-6l10-6v12"/>',
    mehndi: '<path d="M13 31V14a2.500 2.500 0 0 1 5 0v10M18 24V9a2.500 2.500 0 0 1 5 0v15M23 24V8a2.500 2.500 0 0 1 5 0v16M28 24V12a2.500 2.500 0 0 1 5 0v20c0 5-1 8-3 12H17c-4-4-7-9-9-15-1-3 3-5 4-2l1 4"/><path d="M23 39a5 5 0 1 1 4-5 2.500 2.500 0 1 1-4-1"/>',
    outfit: '<path d="M18 5l3 4h6l3-4 5 4-4 6v5H17v-5l-4-6zM17 20C14 28 10 35 6 43h36c-4-8-8-15-11-23M9 37h30M21 20l-3 17M27 20l3 17"/>',
    dhol: '<path d="M10 12c-5 4-5 20 0 24 5-4 5-20 0-24zM38 12c-5 4-5 20 0 24 5-4 5-20 0-24zM10 12c9-4 19-4 28 0M10 36c9 4 19 4 28 0M14 19l6 19 5-28 5 28 5-21"/>',
    card: '<path d="M5 13h38v27H5zM5 13l19 15 19-15"/><circle cx="24" cy="28" r="3.500"/>',
    garland: '<path d="M10 6C7 28 14 38 24 40 34 38 41 28 38 6" stroke-width="6.500" stroke-dasharray="0 7.600"/><circle cx="24" cy="42" r="3.500"/>',
    car: '<path d="M9 34H4v-8l7-3 5-9h16l7 9 5 3v8h-5M18 34h12M11 23h28M24 14v9"/><circle cx="13.500" cy="34" r="4.500"/><circle cx="34.500" cy="34" r="4.500"/>',
    cake: '<path d="M7 42h34V31H7zM12 31v-9h24v9M17 22v-7h14v7M24 15v-4M24 9c-2-2 0-4 0-5 0 1 2 3 0 5zM7 36q4.200 4 8.500 0t8.500 0 8.500 0 8.500 0"/>'
  };

  const boxes = $$('#list input');
  const services = boxes.map(b => ({
    box: b, id: b.value, price: +b.dataset.price, icon: ICONS[b.dataset.icon] || '<circle cx="24" cy="24" r="10"/>',
    row: b.closest('.row'), name: $('b', b.closest('.row')).textContent
  }));
  const N = services.length;

  // Same lotus petal as the painted artwork, pointing up from 0,0.
  const petal = (L, w) => `M0 0C${-w * .7} ${-L * .1} ${-w * 1.28} ${-L * .5} ${-w * .66} ${-L * .79}C${-w * .4} ${-L * .92} ${-w * .13} ${-L * .94} 0 ${-L}C${w * .13} ${-L * .94} ${w * .4} ${-L * .92} ${w * .66} ${-L * .79}C${w * 1.28} ${-L * .5} ${w * .7} ${-L * .1} 0 0Z`;
  const veins = (L, w) => [-.8, -.4, 0, .4, .8].map(t => `M${t * w * .3} ${-L * .42}Q${t * w * 1.15} ${-L * .6} ${t * w * .3} ${-L * .9}`).join('');
  const ring = (n, off, make) => Array.from({ length: n }, (_, i) => make((i + off) * 360 / n, i)).join('');

  /* ---- planner lotus ---- */
  const L = 312, R = 216;
  function drawLotus() {
    const W = Math.min(64, 770 / N);
    $('#lotus').innerHTML = `<svg viewBox="-330 -330 660 660"><defs>
      <linearGradient id="lp" x1="0" y1="1" x2="0" y2="0"><stop offset=".25" stop-color="#f8b6c3"/><stop offset=".6" stop-color="#e4668a"/><stop offset="1" stop-color="#b92a55"/></linearGradient>
      <linearGradient id="lh" x1="0" y1="1" x2="0" y2="0"><stop offset=".3" stop-color="#fffaf7"/><stop offset="1" stop-color="#f4a3b4"/></linearGradient></defs>
      <g id="turn">${ring(N, .5, (a, i) => `<g transform="rotate(${a})" style="--i:${i}"><path class="sepal" d="${petal(286, W * .62)}"/></g>`)}
      ${ring(N, 0, (a, i) => {
        const r = a * Math.PI / 180;
        return `<g class="pt" data-i="${i}" style="--i:${i}"><title>${services[i].name}</title><g transform="rotate(${a})"><g class="pt__s"><path class="pt__f" d="${petal(L, W)}"/><path class="pt__v" d="${veins(L, W)}"/></g></g>
          <g class="pt__i" transform="translate(${R * Math.sin(r) - 25} ${-R * Math.cos(r) - 25}) scale(1.04)">${services[i].icon}</g></g>`;
      })}
      ${ring(N, .5, (a, i) => `<g transform="rotate(${a})" style="--i:${i}"><path class="heart" d="${petal(136, 26)}"/></g>`)}</g>
      <g class="pod">${ring(28, 0, a => `<g transform="rotate(${a})"><path d="M0 -66V-88" stroke="#e8920c" stroke-width="2"/><circle cy="-90" r="3.600" fill="#f7a823"/></g>`)}
        <circle r="70" fill="#fbc65f" stroke="#e8920c" stroke-width="2"/><g id="pod"></g></g><g id="dust"></g></svg>`;
    $$('.pt').forEach(g => {
      const s = services[g.dataset.i];
      s.petal = g;
      g.addEventListener('click', () => { s.box.checked = !s.box.checked; sync(true); });
      g.addEventListener('pointerenter', () => s.row.classList.add('is-hot'));
      g.addEventListener('pointerleave', () => s.row.classList.remove('is-hot'));
      s.row.addEventListener('pointerenter', () => g.classList.add('is-hot'));
      s.row.addEventListener('pointerleave', () => g.classList.remove('is-hot'));
    });
  }

  // Small lotus that shows the same petals (plan bar, plan card, wedding days).
  function setMini(el, ids) {
    if (!el.firstChild) {
      el.innerHTML = `<svg viewBox="-100 -100 200 200" aria-hidden="true">${ring(N, 0, (a, i) => `<g transform="rotate(${a})" style="--k:${i}" data-id="${services[i].id}"><path class="o" d="${petal(94, 19)}"/><path class="f" d="${petal(94, 19)}"/></g>`)}</svg>`;
    }
    $$('g', el).forEach(g => g.classList.toggle('on', ids.includes(g.dataset.id)));
  }

  /* ---- flourishes that answer a choice ---- */
  const inView = el => { const b = el.getBoundingClientRect(); return b.width > 0 && b.bottom > 0 && b.top < innerHeight; };

  function pollen(i) {           // a puff of pollen from the petal that just opened
    const a = i * 2 * Math.PI / N, x = R * Math.sin(a), y = -R * Math.cos(a), dust = $('#dust');
    for (let k = 0; k < 10; k++) {
      const c = document.createElementNS('http://www.w3.org/2000/svg', 'circle'), t = a + (k - 4.5) * .3, d = 70 + (k % 3) * 34;
      c.setAttribute('r', 3 + k % 3 * 1.6); c.setAttribute('fill', k % 2 ? '#f7a823' : '#e8920c');
      dust.append(c);
      c.animate([{ transform: `translate(${x}px,${y}px)`, opacity: 1 }, { transform: `translate(${x + d * Math.sin(t)}px,${y - d * Math.cos(t)}px)`, opacity: 0 }],
        { duration: 750 + k * 25, easing: 'cubic-bezier(.1,.7,.3,1)', fill: 'both' }).finished.then(() => c.remove(), () => c.remove());
    }
  }
  const loose = (fill, w = 15) => { const e = document.createElement('i'); e.className = 'fly'; e.innerHTML = `<svg viewBox="-20 -44 40 46"><path d="${petal(42, w)}" fill="${fill}" stroke="#9d2249" stroke-width="1.2"/></svg>`; document.body.append(e); return e; };

  function fly(from, count) {    // petals travel from the button to the plan
    let goal, x1, y1;
    if (!bar.hidden) {           // the bar may still be sliding in, so aim at where it will rest
      goal = $('.mini', bar).offsetWidth ? $('.mini', bar) : $('strong', bar);
      const shift = getComputedStyle(bar).getPropertyValue('--tx').trim() === '-50%' ? bar.offsetWidth / 2 : 0;
      x1 = bar.offsetLeft - shift + goal.offsetLeft + goal.offsetWidth / 2;
      y1 = bar.offsetTop + bar.offsetHeight / 2;
    } else {
      goal = [$('.mini--card'), $('.sum__n')].find(inView);
      if (!goal) return;
      const b = goal.getBoundingClientRect();
      x1 = b.x + b.width / 2; y1 = b.y + b.height / 2;
    }
    const a = from.getBoundingClientRect(), x0 = a.x + a.width / 2, y0 = a.y + a.height / 2;
    for (let k = 0; k < count; k++) {
      const e = loose('#e4668a'), side = (k - (count - 1) / 2) * 46;
      e.animate([
        { transform: `translate(${x0}px,${y0}px) rotate(${side}deg) scale(.5)`, opacity: 0 },
        { transform: `translate(${x0 + side}px,${y0 - 90 - k % 2 * 34}px) rotate(${side * 2}deg) scale(1.15)`, opacity: 1, offset: .35 },
        { transform: `translate(${x1}px,${y1}px) rotate(${side * 2 + 260}deg) scale(.35)`, opacity: .9 }
      ], { duration: 950, delay: k * 70, easing: 'cubic-bezier(.45,.05,.35,1)', fill: 'both' }).finished.then(() => {
        e.remove();
        if (k === count - 1) { goal.classList.remove('bump'); void goal.offsetWidth; goal.classList.add('bump'); }
      }, () => e.remove());
    }
  }
  function fullBloom() {         // all petals chosen: one slow turn and a shower of petals
    $('#turn').animate([{ transform: 'rotate(0)' }, { transform: `rotate(${360 / N}deg)` }, { transform: 'rotate(0)' }], { duration: 2600, easing: 'ease-in-out' });
    const tones = ['#e4668a', '#f3a3b3', '#f7a823', '#fbc65f', '#c7365f'];
    for (let k = 0; k < 42; k++) {
      const e = loose(tones[k % 5], 12 + k % 4 * 2), x = (k * 61.8 % 100) / 100 * innerWidth, sway = (k % 2 ? 1 : -1) * (40 + k % 5 * 16);
      e.animate([
        { transform: `translate(${x}px,-60px) rotate(0)` },
        { transform: `translate(${x + sway}px,${innerHeight * .5}px) rotate(${sway * 3}deg)` },
        { transform: `translate(${x - sway * .4}px,${innerHeight + 60}px) rotate(${sway * 6}deg)` }
      ], { duration: 2600 + k % 7 * 330, delay: k * 38, easing: 'linear', fill: 'both' }).finished.then(() => e.remove(), () => e.remove());
    }
  }
  function roll(el, to) {        // count the total up or down
    const from = el._n ?? 0;
    el._n = to; cancelAnimationFrame(el._r); clearTimeout(el._t);
    if (from === to || !el._ready || !lively()) { el.textContent = rupees(to); el._ready = true; return; }
    const t0 = performance.now(), end = () => { cancelAnimationFrame(el._r); el.textContent = rupees(to); };
    const step = t => { const k = Math.min(1, Math.max(0, t - t0) / 500), e = 1 - (1 - k) ** 3; el.textContent = rupees(Math.round((from + (to - from) * e) / 1000) * 1000); if (k < 1) el._r = requestAnimationFrame(step); };
    el._r = requestAnimationFrame(step); el._t = setTimeout(end, 620);
  }

  /* ---- wedding days ---- */
  const days = $$('.day').map((el, k) => ({ el, k, ids: el.dataset.ids.split(','), btn: $('[data-add]', el), head: $('h3 button', el) }));
  function openDay(d) {
    days.forEach(o => { o.el.classList.toggle('is-open', o === d); o.head.setAttribute('aria-expanded', o === d); });
  }
  days.forEach(d => {
    d.el.style.setProperty('--k', d.k);
    setMini($('.mini', d.el), d.ids);
    $('ul', d.el).innerHTML = services.filter(s => d.ids.includes(s.id)).map(s => `<li>${s.name}</li>`).join('');
    d.head.addEventListener('click', () => openDay(d));
    d.btn.addEventListener('click', () => {
      const add = services.filter(s => d.ids.includes(s.id) && !s.box.checked);
      add.forEach(s => { s.box.checked = true; });
      sync(true);
      if (add.length && lively()) fly(d.btn, add.length);
    });
  });
  $$('.ph').forEach(p => p.addEventListener('click', () => {
    openDay(days[p.dataset.day]);
    $('#days').scrollIntoView({ behavior: calm.matches ? 'auto' : 'smooth' });
  }));

  /* ---- keep every view of the plan in step ---- */
  const bar = $('#bar');
  let quiet = false;             // true while the planner total or the form is on screen
  let before = [];
  function sync(byVisitor) {
    const on = services.filter(s => s.box.checked), ids = on.map(s => s.id), total = on.reduce((t, s) => t + s.price, 0);
    const fresh = ids.filter(id => !before.includes(id)), changed = fresh.length || before.length !== ids.length;
    services.forEach(s => s.petal.classList.toggle('is-on', s.box.checked));
    if (changed || !$('#pod').firstChild) {
      $('#pod').innerHTML = on.length
        ? `<text class="n" y="6">${on.length}</text><text class="of" y="32">of ${N} petals</text>`
        : '<text class="hi" y="-5" lang="hi">शुभ</text><text class="hi" y="33" lang="hi">विवाह</text>';
      $('[data-chosen]').innerHTML = on.map(s => `<li${byVisitor === true && fresh.includes(s.id) ? ' class="new"' : ''}><span>${s.name}</span><span>${rupees(s.price)}</span></li>`).join('');
    }
    $$('[data-total]').forEach(e => roll(e, total));
    $$('[data-count]').forEach(e => { e.textContent = on.length === N ? `All ${N} services chosen` : on.length ? plural(on.length) + ' chosen' : 'No services chosen yet'; });
    $('[data-clear]').hidden = !on.length;
    $('[data-empty]').hidden = !!on.length;
    days.forEach(d => {
      const left = d.ids.filter(id => !ids.includes(id)).length;
      d.btn.textContent = !left ? 'All in your plan' : left === d.ids.length ? `Add ${plural(left)}` : `Add ${left} more`;
      d.btn.classList.toggle('is-done', !left);
    });
    setMini($('.mini', bar), ids); setMini($('.mini--card'), ids);
    if (on.length) $('#err').hidden = true;
    showBar(on.length);
    if (byVisitor === true && changed) {
      $('#say').textContent = `${on.length} of ${N} services chosen, starting total ${rupees(total)}`;
      if (lively()) {
        if (inView($('#lotus'))) fresh.forEach(id => pollen(services.findIndex(s => s.id === id)));
        if (on.length === N && fresh.length) fullBloom();
      }
    }
    before = ids;
  }
  const showBar = n => { bar.hidden = quiet || !n; };

  drawLotus();
  boxes.forEach(b => b.addEventListener('change', () => sync(true)));
  $('[data-clear]').addEventListener('click', () => { boxes.forEach(b => { b.checked = false; }); sync(true); boxes[0].focus({ preventScroll: true }); });
  addEventListener('pageshow', sync);   // keeps the lotus right after Back or refresh
  sync();

  const seen = new Set();
  const io = new IntersectionObserver(es => {
    es.forEach(e => (e.isIntersecting ? seen.add(e.target) : seen.delete(e.target)));
    quiet = seen.size > 0;
    showBar(boxes.filter(b => b.checked).length);
  });
  [$('.sum'), $('#send'), $('.foot')].forEach(e => io.observe(e));

  /* ---- sections rise as they come into view (once) ---- */
  if (!calm.matches && 'IntersectionObserver' in window) {
    $$('h2').forEach(h => { h.innerHTML = h.textContent.trim().split(/\s+/).map((w, i) => `<span class="w"><span style="--k:${i}">${w}</span></span>`).join(' '); });
    $$('.plan__head p,.days__head p,.sum,.card').forEach(e => e.classList.add('soft'));
    const lotus = $('#lotus svg');
    const reveal = new IntersectionObserver(es => es.forEach(e => {
      if (!e.isIntersecting) return;
      reveal.unobserve(e.target);
      if (e.target === lotus) {
        lotus.classList.add('enter');
        setTimeout(() => {
          lotus.classList.remove('enter');
          // a ripple of petals shows that they can be tapped
          if (!before.length && lively()) services.forEach((s, i) => setTimeout(() => { s.petal.classList.add('is-hot'); setTimeout(() => s.petal.classList.remove('is-hot'), 300); }, i * 80));
        }, 700 + N * 65 + 500);
      }
      e.target.classList.remove('wait');
    }), { threshold: .2 });
    [...$$('h2,.soft,.days__row,.stages li'), lotus].forEach(e => { e.classList.add('wait'); reveal.observe(e); });
  }

  // Moving scenery rests while it is out of view.
  const rest = new IntersectionObserver(es => es.forEach(e => e.target.classList.toggle('is-away', !e.isIntersecting)));
  $$('.hero,.days,.foot').forEach(e => rest.observe(e));

  /* ---- pause button ---- */
  const pause = $('.calm');
  const setStill = still => { root.classList.toggle('still', still); pause.textContent = still ? 'Play animation' : 'Pause animation'; };
  if (calm.matches) pause.hidden = true;
  try { if (localStorage.getItem('kamal-still')) setStill(true); } catch {}
  pause.addEventListener('click', () => {
    const still = !root.classList.contains('still');
    setStill(still);
    try { still ? localStorage.setItem('kamal-still', '1') : localStorage.removeItem('kamal-still'); } catch {}
  });

  /* ---- the hero leans gently with the mouse ---- */
  if (matchMedia('(hover:hover) and (pointer:fine)').matches && !calm.matches) {
    const hero = $('.hero'), layers = $$('[data-depth]', hero).map(el => ({ el, d: +el.dataset.depth }));
    let tx = 0, ty = 0, x = 0, y = 0, raf = 0;
    const lean = () => {
      x += (tx - x) * .07; y += (ty - y) * .07;
      layers.forEach(l => { l.el.style.transform = `translate3d(${(x * l.d).toFixed(2)}px,${(y * l.d * .5).toFixed(2)}px,0)`; });
      raf = Math.abs(tx - x) + Math.abs(ty - y) > .003 ? requestAnimationFrame(lean) : 0;
    };
    const aim = (a, b) => { tx = a; ty = b; if (!raf) raf = requestAnimationFrame(lean); };
    hero.addEventListener('pointermove', e => { if (lively()) aim(e.clientX / innerWidth * 2 - 1, e.clientY / innerHeight * 2 - 1); });
    hero.addEventListener('pointerleave', () => aim(0, 0));
  }

  /* ---- small-screen menu ---- */
  const menu = $('.top__menu'), nav = $('#nav');
  const setMenu = open => { nav.classList.toggle('is-open', open); menu.setAttribute('aria-expanded', open); menu.textContent = open ? 'Close' : 'Menu'; };
  menu.addEventListener('click', () => setMenu(!nav.classList.contains('is-open')));
  nav.addEventListener('click', e => { if (e.target.closest('a')) setMenu(false); });
  addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('is-open')) { setMenu(false); menu.focus(); } });

  /* ---- form + live plan card ---- */
  const form = $('#send'), date = $('#date'), city = $('#city'), name = $('#name'), send = $('.btn', form);
  const today = new Date(); date.min = new Date(today - today.getTimezoneOffset() * 6e4).toISOString().slice(0, 10);
  function card() {
    $('[data-names]').textContent = name.value.trim() || 'Your wedding plan';
    const d = date.value ? new Date(date.value + 'T00:00').toLocaleDateString('en-IN', { day: 'numeric', month: 'long', year: 'numeric' }) : '';
    $('[data-when]').textContent = [d, city.value.trim()].filter(Boolean).join(', ') || 'Add a date and a city';
    send.disabled = false; send.textContent = 'Send my plan';
  }
  [name, date, city].forEach(i => i.addEventListener('input', card));
  $('#budget').addEventListener('change', e => { [form.min_budget.value, form.max_budget.value] = e.target.value.split(','); });
  const fail = html => { const p = $('#err'); p.innerHTML = html; p.hidden = false; };
  form.addEventListener('submit', e => {
    if (!boxes.some(b => b.checked)) {
      e.preventDefault();
      fail('Your plan has no services yet. <a href="#plan">Choose at least one petal</a>, then send it.');
    } else if (location.protocol === 'file:') {
      e.preventDefault();
      fail('This page was opened as a file, so it cannot send. Start XAMPP and open <b>http://localhost/wedding/frontend_kamal/</b>, then send your plan.');
    } else {
      send.disabled = true; send.textContent = 'Sending your plan';
    }
  });
  addEventListener('pageshow', card);
})();
