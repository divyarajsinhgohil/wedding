(() => {
  const { Cloth, sampleMotif, sampleText, joinMotifs } = window.Bandhani;
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const inr = n => '₹' + n.toLocaleString('en-IN');

  /* Same ids and base prices as the wedding_features table (config/migrate.php).
     When this page becomes PHP, print this array from the database instead. */
  const SERVICES = [
    { id: 1,  name: 'Venue',                 price: 150000, motif: 'haveli',  about: 'Banquet hall or lawn, with a bridal suite and parking.' },
    { id: 2,  name: 'Mandap and stage',      price: 65000,  motif: 'mandap',  about: 'Fresh marigold and rose mandap, with lighting.' },
    { id: 3,  name: 'Photos and film',       price: 55000,  motif: 'camera',  about: 'Full-day candid cover, drone, 4K film and an album.' },
    { id: 4,  name: 'Catering',              price: 120000, motif: 'thali',   about: '35 or more dishes, live chaat and dessert counters.' },
    { id: 5,  name: 'Bridal makeup',         price: 25000,  motif: 'bride',   about: 'Trial session, hair and draping included.' },
    { id: 6,  name: 'Mehndi artists',        price: 15000,  motif: 'hand',    about: 'Bridal henna, plus artists for your guests.' },
    { id: 7,  name: 'Lehenga and sherwani',  price: 85000,  motif: 'lehenga', about: 'Custom-fitted outfits with jewellery on rent.' },
    { id: 8,  name: 'DJ and dhol',           price: 35000,  motif: 'dhol',    about: 'Sound, lights and a live dhol player.' },
    { id: 9,  name: 'Kankotri',              price: 18000,  motif: 'card',    about: '200 printed cards and a WhatsApp invite.' },
    { id: 10, name: 'Flowers and varmala',   price: 22000,  motif: 'varmala', about: 'Rose varmalas, bouquets and car flowers.' },
    { id: 11, name: 'Car and guest shuttle', price: 28000,  motif: 'car',     about: 'Decorated vintage or luxury car, plus a shuttle.' },
    { id: 12, name: 'Wedding cake',          price: 16000,  motif: 'cake',    about: 'Three-tier custom cake and cupcakes.' }
  ];
  const TIED = 0.8;    // openness of a service that is not picked
  const form = $('#plan-form');

  /* ---------- service squares ---------- */
  const sum = $('.services__sum');
  for (const s of SERVICES) {
    const cell = document.createElement('label');
    cell.className = 'service';
    cell.innerHTML = `
      <input type="checkbox" name="features[]" value="${s.id}" form="plan-form">
      <canvas aria-hidden="true"></canvas>
      <span class="service__text"><b>${s.name}</b><span>${s.about}</span><em>from ${inr(s.price)}</em></span>`;
    sum.before(cell);
    s.cell = cell;
    s.input = $('input', cell);
    s.cloth = new Cloth($('canvas', cell), sampleMotif(MOTIFS[s.motif]), { open: TIED });
    const peek = v => () => { if (!s.input.checked) s.cloth.setOpen(v, { spread: 160 }); };
    cell.addEventListener('pointerenter', e => e.pointerType === 'mouse' && peek(1)());
    cell.addEventListener('pointerleave', e => e.pointerType === 'mouse' && peek(TIED)());
    s.input.addEventListener('change', update);
  }

  /* ---------- functions ---------- */
  const functions = $$('[data-fn]').map(btn => ({
    btn, name: btn.dataset.fn, label: btn.textContent, on: false,
    needs: btn.dataset.needs.split(',').map(Number)
  }));
  const service = id => SERVICES.find(s => s.id === id);
  for (const f of functions) {
    f.btn.addEventListener('click', () => {
      f.on = !f.on;
      const stillNeeded = new Set(functions.filter(o => o.on).flatMap(o => o.needs));
      for (const id of f.needs) service(id).input.checked = f.on || stillNeeded.has(id);
      update();
    });
  }

  /* ---------- one place that keeps everything in step ---------- */
  const card = Object.fromEntries($$('[data-card]').map(el => [el.dataset.card, el]));
  const bar = $('.bar');
  let planInView = false;

  function update() {
    for (const s of SERVICES) {
      const on = s.input.checked;
      if (on === !!s.on) continue;
      s.on = on;
      s.cell.classList.toggle('is-on', on);
      s.cloth.setInk(on ? 'haldi' : 'red');
      s.cloth.setOpen(on ? 1.12 : TIED);
    }
    for (const f of functions) {
      if (f.on && f.needs.some(id => !service(id).on)) f.on = false;
      f.btn.setAttribute('aria-pressed', f.on);
      f.btn.textContent = f.on ? 'In your plan. Remove?' : f.label;
    }
    const picked = SERVICES.filter(s => s.on);
    const total = picked.reduce((t, s) => t + s.price, 0);
    const count = picked.length === 1 ? '1 service' : picked.length + ' services';
    $('[data-count]').textContent = picked.length ? count + ' in your plan' : 'Nothing picked yet';
    $('[data-total]').textContent = picked.length ? inr(total) : '';
    $('[data-bar=count]').textContent = count;
    $('[data-bar=total]').textContent = 'from ' + inr(total);
    card.total.textContent = inr(total);
    card.list.innerHTML = picked.length
      ? picked.map(s => `<li><span>${s.name}</span><span>${inr(s.price)}</span></li>`).join('')
      : '<li class="is-empty">Services you pick will be listed here.</li>';
    if (picked.length) showError('');
    showBar(picked.length);
  }
  function showBar(n = SERVICES.filter(s => s.on).length) { bar.hidden = !n || planInView; }

  /* ---------- the card fills in as you type ---------- */
  const field = n => form.elements[n];
  const today = new Date(); today.setHours(0, 0, 0, 0);
  const iso = d => [d.getFullYear(), String(d.getMonth() + 1).padStart(2, '0'), String(d.getDate()).padStart(2, '0')].join('-');
  field('wedding_date').min = iso(today);

  function fillCard() {
    card.name.textContent = field('name').value.trim() || 'Your names here';
    const v = field('wedding_date').value;
    if (v) {
      const d = new Date(v + 'T00:00');
      const days = Math.round((d - today) / 864e5);
      const left = days > 1 ? `, ${days.toLocaleString('en-IN')} days to go` : days === 1 ? ', tomorrow' : '';
      card.when.textContent = d.toLocaleDateString('en-IN', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) + left;
    } else card.when.textContent = 'Pick a date';
    const guests = Number(field('guest_count').value) || 0;
    card.where.textContent = `${field('city').value.trim() || 'City'}, ${guests.toLocaleString('en-IN')} guests`;
  }
  form.addEventListener('input', fillCard);
  $('#budget').addEventListener('change', e => {
    [field('min_budget').value, field('max_budget').value] = e.target.value.split(',');
  });

  /* ---------- sending ---------- */
  const error = $('.plan__error');
  function showError(html) { error.hidden = !html; error.innerHTML = html; }
  form.addEventListener('submit', e => {
    if (!SERVICES.some(s => s.input.checked)) {
      e.preventDefault();
      return showError('Pick at least one service first. <a href="#services">Go to services</a>');
    }
    if (location.protocol === 'file:') {
      e.preventDefault();
      return showError('This page is open as a file, so the form has nowhere to go. Start Apache and MySQL, then open it at http://localhost/wedding/frontend_bandhani/');
    }
    /* The database has no column for functions, so send them with the notes. */
    const chosen = functions.filter(f => f.on).map(f => f.name);
    if (chosen.length) {
      const notes = field('notes');
      const own = notes.value.replace(/\n?Functions: .*$/, '').trim();
      notes.value = (own ? own + '\n' : '') + 'Functions: ' + chosen.join(', ');
    }
  });

  /* ---------- menu ---------- */
  const menu = $('.top__menu'), nav = $('.top__nav');
  const setMenu = open => { menu.setAttribute('aria-expanded', open); nav.classList.toggle('is-open', open); menu.textContent = open ? 'Close' : 'Menu'; };
  menu.addEventListener('click', () => setMenu(menu.getAttribute('aria-expanded') !== 'true'));
  nav.addEventListener('click', e => e.target.closest('a') && setMenu(false));
  addEventListener('keydown', e => e.key === 'Escape' && setMenu(false));

  /* ---------- draw the cloth ---------- */
  $$('canvas[data-motif]').forEach((cv, i) => {
    const inHero = cv.closest('.hero');
    const c = new Cloth(cv, sampleMotif(MOTIFS[cv.dataset.motif]), { open: 1, start: inHero ? 0.25 : 1, tug: !!inHero || !!cv.closest('.garba') });
    if (inHero) c.setOpen(1, { from: [50, 50], spread: 500 + i * 160 });
  });
  const once = (el, fn, margin = '0px 0px -20% 0px') => {
    const io = new IntersectionObserver(([x]) => { if (x.isIntersecting) { io.disconnect(); fn(); } }, { rootMargin: margin });
    io.observe(el);
  };
  $$('canvas[data-text]').forEach(async cv => {
    const sheet = await sampleText(cv.dataset.text, '170px "Kumar One"', (Number(cv.dataset.gap) || 6.4) * (innerWidth < 1100 ? 1.5 : 1));
    cv.style.aspectRatio = sheet.w + ' / ' + sheet.h;
    const c = new Cloth(cv, sheet, { open: 0.3 });
    once(cv, () => c.setOpen(1, { from: [0, sheet.h / 2], spread: 700 }));
  });
  const jaan = ['horse', 'elephant', 'dancer', 'dhol', 'dancer', 'elephant', 'kalash', 'horse', 'elephant', 'dancer', 'dhol', 'dancer', 'elephant', 'kalash', 'horse', 'elephant'];
  const jaanCv = $('.end__jaan');
  const fits = Math.max(5, Math.min(jaan.length, Math.round(innerWidth / 116)));
  jaanCv.style.aspectRatio = fits + ' / 1';
  new Cloth(jaanCv, joinMotifs(jaan.slice(0, fits).map(m => sampleMotif(MOTIFS[m]))), { open: 1 });

  /* ---------- scroll: thread and plan bar ---------- */
  const thread = $('.next');
  const pull = () => {
    const b = thread.getBoundingClientRect();
    const p = Math.min(1, Math.max(0, (innerHeight * 0.95 - b.top) / (innerHeight * 0.75)));
    thread.style.setProperty('--pull', p.toFixed(3));
  };
  addEventListener('scroll', pull, { passive: true });
  addEventListener('resize', pull);
  pull();
  new IntersectionObserver(([x]) => { planInView = x.isIntersecting; showBar(); }).observe($('#plan'));

  update();
  fillCard();
})();
