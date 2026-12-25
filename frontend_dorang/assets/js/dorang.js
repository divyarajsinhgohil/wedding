/* Do Rang theme: one line between red and white. Everything here is an enhancement;
   the pages read and the form sends without it, apart from the live plan card. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];
  const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---- menu ---- */
  const menu = $('.top__menu'), nav = $('#nav');
  const setMenu = on => { nav.classList.toggle('is-open', on); menu.setAttribute('aria-expanded', on); menu.textContent = on ? 'Close' : 'Menu'; };
  menu.addEventListener('click', () => setMenu(!nav.classList.contains('is-open')));
  nav.addEventListener('click', e => { if (e.target.closest('a')) setMenu(false); });
  addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('is-open')) { setMenu(false); menu.focus(); } });

  /* ---- the thread under the header shows how red the current section is ---- */
  const thread = $('.thread'), shares = $$('main [data-share], .foot');
  if (shares.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) thread.style.setProperty('--share', e.target.dataset.share / 100); }), { rootMargin: '-45% 0px -54% 0px' });
    shares.forEach(s => io.observe(s));
  }

  /* ---- photos open from their middle, once ---- */
  if (!calm && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.remove('wait'); io.unobserve(e.target); } }), { threshold: .12 });
    $$('.ph, .next li').forEach(el => { el.classList.add('wait'); io.observe(el); });
  }

  /* ---- hero: drag the line, or lean it with the mouse ---- */
  const hero = $('.hero');
  if (hero) {
    const seam = $('.seam', hero);
    let s = 50, goal = 50, raf = 0, drag = null, held = false;
    const paint = () => {
      s += (goal - s) * (drag ? .45 : .11);
      if (Math.abs(goal - s) < .05) s = goal;
      hero.style.setProperty('--s', s.toFixed(2));
      raf = s === goal ? 0 : requestAnimationFrame(paint);
    };
    const to = v => {
      goal = Math.min(84, Math.max(16, v));
      if (calm) { s = goal; hero.style.setProperty('--s', s); } else if (!raf) raf = requestAnimationFrame(paint);
    };
    seam.addEventListener('pointerdown', e => { drag = { x: e.clientX, moved: false }; seam.setPointerCapture(e.pointerId); });
    seam.addEventListener('pointermove', e => {
      if (!drag) return;
      if (Math.abs(e.clientX - drag.x) > 5) drag.moved = held = true;
      if (drag.moved) to(e.clientX / innerWidth * 100);
    });
    const drop = () => { if (drag) { const moved = drag.moved; drag = null; if (moved) seam.addEventListener('click', e => e.preventDefault(), { once: true, capture: true }); } };
    seam.addEventListener('pointerup', drop);
    seam.addEventListener('pointercancel', drop);
    seam.addEventListener('keydown', e => {
      if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') { e.preventDefault(); held = true; to(goal + (e.key === 'ArrowLeft' ? -8 : 8)); }
    });
    if (matchMedia('(hover:hover)').matches) {
      $$('.half', hero).forEach((h, i) => h.addEventListener('pointerenter', () => { if (!drag && !held) to(i ? 43 : 57); }));
      hero.addEventListener('pointerleave', () => { if (!drag && !held) to(50); });
    }
  }

  /* ---- stacked photos that follow a list ---- */
  function show(stack, i) {
    const all = $$('.stack__i', stack), next = all[i], now = $('.is-on', stack);
    if (!next || next === now) return;
    all.forEach(a => a.classList.remove('was-on'));
    now?.classList.replace('is-on', 'was-on');
    void next.offsetWidth;
    next.classList.add('is-on');
  }
  const eager = box => $$('img', box).forEach(i => { i.loading = 'eager'; });
  const pairs = $$('.pair');
  if (pairs.length) {
    const stacks = $$('.pairs > .stack');
    const pick = i => { pairs.forEach((p, k) => p.classList.toggle('is-on', k === i)); stacks.forEach(st => show(st, i)); };
    pairs.forEach((p, i) => { p.addEventListener('pointerenter', () => pick(i)); p.addEventListener('click', () => pick(i)); });
    $('.pairs').addEventListener('pointerenter', () => stacks.forEach(eager), { once: true });
  }
  const names = $('.names');
  if (names) {
    const stack = $('.ind__ph'), items = $$('li', names);
    const pick = i => { items.forEach((l, k) => l.classList.toggle('is-on', k === i)); show(stack, i); };
    items[5].classList.add('is-on');
    items.forEach((l, i) => { l.addEventListener('pointerenter', () => pick(i)); $('a', l).addEventListener('focus', () => pick(i)); });
    names.addEventListener('pointerenter', () => eager(stack), { once: true });
  }

  /* ---- planner ---- */
  const plan = $('#plan');
  if (!plan) return;
  const rupees = n => '₹' + n.toLocaleString('en-IN');
  // photo and focal point for the picture behind the plan card
  const PHOTO = { gujarati: ['gujarati', '50% 0'], punjabi: ['sikh-groom', '50% 0'], marathi: ['marathi', '86% 0'], bengali: ['bengali', '45% 0'], 'tamil-telugu': ['telugu', '55% 0'], kerala: ['kerala', '68% 0'], rajasthani: ['palace', '50% 0'], nikah: ['nikah', '48% 0'], church: ['church', '50% 0'], garden: ['garden-couple', '55% 0'], beach: ['beach', '50% 0'], city: ['city', '40% 0'], marquee: ['marquee', '30% 0'], two: ['two-table', '60% 0'] };
  const card = $('.card', plan);
  card.insertAdjacentHTML('afterbegin', '<div class="card__half card__half--l"><img alt=""></div><div class="card__half card__half--r"><img alt=""></div>');
  const [left, right] = $$('.card__half img', card);
  const picks = $$('.pick input', plan), hint = $('[data-hint]', plan);
  const chosen = g => $(`input[name=style_${g}]:checked`, plan);
  const kind = () => $('input[name=kind]:checked', plan)?.value || '';
  let touched = false;           // once the visitor edits the ticks, we stop changing them

  const src = (img, [name, at]) => { const u = `assets/img/${name}.webp`; if (img.getAttribute('src') !== u) { img.src = u; img.style.objectPosition = at; } };
  const small = t => (t === 'Just the two of you' ? 'two-person' : t.toLowerCase());
  const phrase = el => (el.dataset.name === 'Nikah' ? 'a nikah' : `a ${el.name === 'style_indian' ? el.dataset.name : small(el.dataset.name)} wedding`);
  const capital = t => t[0].toUpperCase() + t.slice(1);
  function title() {
    const k = kind(), a = chosen('indian'), b = chosen('international');
    if (k === 'indian') return a ? capital(phrase(a)) : 'An Indian wedding';
    if (k === 'international') return b ? capital(phrase(b)) : 'An international wedding';
    if (k === 'both') return a && b ? `${a.dataset.name} and ${small(b.dataset.name)}` : 'Both ceremonies';
    return 'Your wedding';
  }
  function sync() {
    const k = kind();
    plan.dataset.type = k;
    $$('.styles', plan).forEach(s => { s.hidden = !(k === 'both' || k === s.dataset.for); });
    src(left, PHOTO[chosen('indian')?.value] || ['laughing-bride', '55% 0']);
    src(right, PHOTO[chosen('international')?.value] || ['veil', '55% 0']);
    const on = picks.filter(p => p.checked), total = on.reduce((t, p) => t + +p.dataset.price, 0);
    $('[data-title]', plan).textContent = title();
    $('[data-list]', plan).innerHTML = on.map(p => `<li><span>${p.dataset.name}</span><span>${rupees(+p.dataset.price)}</span></li>`).join('');
    $('[data-none]', plan).hidden = !!on.length;
    $$('[data-total]', plan).forEach(e => { e.textContent = rupees(total); });
    $('[data-count]', plan).textContent = on.length ? on.length + (on.length === 1 ? ' service' : ' services') : 'No services yet';
    const d = $('#date').value ? new Date($('#date').value + 'T00:00').toLocaleDateString('en-IN', { day: 'numeric', month: 'long', year: 'numeric' }) : '';
    $('[data-when]', plan).textContent = [d, $('#city').value.trim()].filter(Boolean).join(', ') || 'Date and city to come';
    if (on.length) $('#err').hidden = true;
  }
  function suggest() {
    if (touched) return;
    const k = kind(), sets = [k !== 'international' && chosen('indian'), k !== 'indian' && chosen('international')].filter(Boolean);
    if (!sets.length) return;
    const ids = new Set(sets.flatMap(s => s.dataset.services.split(',')));
    picks.forEach(p => { p.checked = ids.has(p.value); });
    hint.textContent = `We ticked what is usually booked for ${sets.map(phrase).join(' and ')}. Change anything you like.`;
  }
  plan.addEventListener('change', e => {
    if (e.target.matches('.pick input')) {
      touched = true;
      $('#say').textContent = `${picks.filter(p => p.checked).length} services, starting total ${rupees(picks.filter(p => p.checked).reduce((t, p) => t + +p.dataset.price, 0))}`;
    }
    if (e.target.matches('[name=kind], [name^=style_]')) suggest();
    if (e.target.id === 'budget') [plan.min_budget.value, plan.max_budget.value] = e.target.value.split(',');
    sync();
  });
  plan.addEventListener('input', e => { if (e.target.matches('#city, #date')) sync(); });

  // plan.html?type=indian&style=kerala opens with that wedding chosen
  const q = new URLSearchParams(location.search);
  const start = $(`input[name=kind][value="${CSS.escape(q.get('type') || '')}"]`, plan);
  if (start && !kind()) {
    start.checked = true;
    const st = q.get('style') && $(`.chip input[value="${CSS.escape(q.get('style'))}"]`, plan);
    if (st) st.checked = true;
    suggest();
  }
  const now = new Date(); $('#date').min = new Date(now - now.getTimezoneOffset() * 6e4).toISOString().slice(0, 10);

  const send = $('[type=submit]', plan), fail = t => { const p = $('#err'); p.innerHTML = t; p.hidden = false; p.scrollIntoView({ block: 'nearest' }); };
  plan.addEventListener('submit', e => {
    if (!picks.some(p => p.checked)) { e.preventDefault(); return fail('Please choose at least one service, then send your plan.'); }
    if (location.protocol === 'file:') { e.preventDefault(); return fail('This page was opened as a file, so it cannot send. Start XAMPP and open <b>http://localhost/wedding/frontend_dorang/plan.html</b>.'); }
    // The admin panel has no field for the wedding type, so it goes in as the first line of the notes.
    const k = kind(), parts = [k !== 'international' && chosen('indian')?.dataset.name, k !== 'indian' && chosen('international')?.dataset.name].filter(Boolean);
    $('input[name=notes]', plan).value = `Wedding type: ${{ indian: 'Indian', international: 'International', both: 'Both ceremonies' }[k]}${parts.length ? ' (' + parts.join(' + ') + ')' : ''}.\n${$('#notes').value.trim()}`.trim();
    send.disabled = true; send.textContent = 'Sending your plan';
  });
  addEventListener('pageshow', () => { send.disabled = false; send.textContent = 'Send my plan'; sync(); });
  sync();
})();
